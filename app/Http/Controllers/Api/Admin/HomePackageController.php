<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ReorderHomePackagesRequest;
use App\Http\Requests\Admin\StoreHomePackageRequest;
use App\Http\Requests\Admin\UpdateHomePackageRequest;
use App\Http\Requests\Admin\UpdateHomePackageSettingsRequest;
use App\Http\Resources\HomePackageResource;
use App\Http\Resources\HomePackageSettingResource;
use App\Models\HomePackage;
use App\Models\HomePackageSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Throwable;

/**
 * ADMIN > HOME > TREATMENT PACKAGES
 * GET    /api/admin/home-packages              -> heading + shob card (inactive o) + icons + limits
 * PUT    /api/admin/home-packages/settings     -> heading / note / button save
 * POST   /api/admin/home-packages              -> notun card (image optional)
 * PUT    /api/admin/home-packages/{package}    -> card bodlano
 * DELETE /api/admin/home-packages/{package}    -> card + chobi file muche
 * POST   /api/admin/home-packages/reorder      -> order bodlano (ids[])
 */
class HomePackageController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'status' => true,
            'data' => [
                'settings' => new HomePackageSettingResource(HomePackageSetting::current()),
                'packages' => HomePackageResource::collection(HomePackage::ordered()->get()),
                'icons' => HomePackage::ICONS,
                'limits' => [
                    'max_packages' => HomePackage::MAX_PACKAGES,
                    'max_items' => HomePackage::MAX_ITEMS,
                    'max_image_kb' => HomePackage::MAX_IMAGE_KB,
                    'min_image_width' => HomePackage::MIN_IMAGE_WIDTH,
                    'min_image_height' => HomePackage::MIN_IMAGE_HEIGHT,
                ],
            ],
        ]);
    }

    public function updateSettings(UpdateHomePackageSettingsRequest $request): JsonResponse
    {
        $data = $request->validated();

        $setting = DB::transaction(function () use ($data, $request) {
            $setting = HomePackageSetting::query()->lockForUpdate()->first() ?? new HomePackageSetting();

            $setting->fill([
                'label' => $data['label'] ?? null,
                'heading' => $data['heading'],
                'highlight' => $data['highlight'] ?? null,
                'subtitle' => $data['subtitle'] ?? null,
                'note' => $data['note'] ?? null,
                'button_label' => $data['button_label'] ?? null,
                'button_link' => $data['button_link'] ?? null,
                'quote_link' => $data['quote_link'],
                'updated_by' => $request->user()->id,
            ])->save();

            return $setting;
        });

        return response()->json([
            'status' => true,
            'message' => 'Section text saved successfully',
            'data' => new HomePackageSettingResource($setting),
        ]);
    }

    public function store(StoreHomePackageRequest $request): JsonResponse
    {
        if (HomePackage::count() >= HomePackage::MAX_PACKAGES) {
            return $this->fail('You can add up to '.HomePackage::MAX_PACKAGES.' packages. Delete one first.');
        }

        // Random naame file save (user er deya naam use hoy na)
        $path = $request->hasFile('image')
            ? $request->file('image')->store(HomePackage::DIR, HomePackage::DISK)
            : null;

        try {
            $package = DB::transaction(fn () => HomePackage::create([
                'title' => $request->input('title'),
                'icon' => $request->input('icon'),
                'items' => array_values($request->input('items')),
                'estimated_cost' => $this->cost($request->input('estimated_cost')),
                'link' => $request->input('link') ?: null,
                'is_popular' => $request->boolean('is_popular'),
                'image_path' => $path,
                'is_active' => $request->boolean('is_active', true),
                'sort_order' => (int) HomePackage::max('sort_order') + 1,
                'created_by' => $request->user()->id,
                'updated_by' => $request->user()->id,
            ]));
        } catch (Throwable $e) {
            // Database e save na hole upload kora file muche feli
            if ($path) {
                (new HomePackage())->deleteImageFile($path);
            }
            throw $e;
        }

        return response()->json([
            'status' => true,
            'message' => 'Package added successfully',
            'data' => new HomePackageResource($package),
        ], 201);
    }

    public function update(UpdateHomePackageRequest $request, HomePackage $package): JsonResponse
    {
        $oldPath = $package->image_path;
        $newPath = $request->hasFile('image')
            ? $request->file('image')->store(HomePackage::DIR, HomePackage::DISK)
            : null;
        $removeImage = ! $newPath && $request->boolean('remove_image');

        try {
            DB::transaction(function () use ($request, $package, $newPath, $removeImage) {
                $data = $request->safe()->only(['title', 'icon']);

                if ($request->has('items')) {
                    $data['items'] = array_values($request->input('items'));
                }
                if ($request->has('estimated_cost')) {
                    $data['estimated_cost'] = $this->cost($request->input('estimated_cost'));
                }
                if ($request->has('link')) {
                    $data['link'] = $request->input('link') ?: null;
                }
                if ($request->has('is_popular')) {
                    $data['is_popular'] = $request->boolean('is_popular');
                }
                if ($request->has('is_active')) {
                    $data['is_active'] = $request->boolean('is_active');
                }
                if ($newPath) {
                    $data['image_path'] = $newPath;
                } elseif ($removeImage) {
                    $data['image_path'] = null;
                }
                $data['updated_by'] = $request->user()->id;

                $package->update($data);
            });
        } catch (Throwable $e) {
            if ($newPath) {
                $package->deleteImageFile($newPath);
            }
            throw $e;
        }

        // Save hoye gele tarpor purono chobi muchi
        if (($newPath || $removeImage) && $oldPath && $oldPath !== $newPath) {
            $package->deleteImageFile($oldPath);
        }

        return response()->json([
            'status' => true,
            'message' => 'Package updated successfully',
            'data' => new HomePackageResource($package->fresh()),
        ]);
    }

    public function destroy(HomePackage $package): JsonResponse
    {
        $package->delete(); // model event chobi file muche dey

        return response()->json([
            'status' => true,
            'message' => 'Package deleted successfully',
        ]);
    }

    public function reorder(ReorderHomePackagesRequest $request): JsonResponse
    {
        $ids = array_map('intval', $request->input('ids'));
        $all = HomePackage::pluck('id')->map(fn ($id) => (int) $id)->all();

        sort($all);
        $check = $ids;
        sort($check);
        if ($check !== $all) {
            return $this->fail('Send the id of every package to change the order.');
        }

        DB::transaction(function () use ($ids) {
            foreach ($ids as $index => $id) {
                HomePackage::whereKey($id)->update(['sort_order' => $index + 1]);
            }
        });

        // update() query model event chalay na, tai nije cache muchi
        Cache::forget(HomePackageSetting::CACHE_KEY);

        return response()->json([
            'status' => true,
            'message' => 'Order saved',
            'data' => HomePackageResource::collection(HomePackage::ordered()->get()),
        ]);
    }

    // Estimated cost: extra space muche, khali hole null
    private function cost($value): ?string
    {
        $v = trim((string) $value);

        return $v === '' ? null : preg_replace('/\s+/u', ' ', $v);
    }

    private function fail(string $message, int $status = 422): JsonResponse
    {
        return response()->json(['status' => false, 'message' => $message], $status);
    }
}
