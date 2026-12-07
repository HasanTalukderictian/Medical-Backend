<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ReorderOffersRequest;
use App\Http\Requests\Admin\StoreOfferRequest;
use App\Http\Requests\Admin\UpdateOfferRequest;
use App\Http\Requests\Admin\UpdateOfferSettingsRequest;
use App\Http\Resources\OfferResource;
use App\Http\Resources\OfferSettingResource;
use App\Models\Offer;
use App\Models\OfferSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Throwable;

/**
 * ADMIN > HOME > WHAT WE OFFER
 * GET    /api/admin/offers              -> heading + shob card (inactive o) + limit
 * PUT    /api/admin/offers/settings     -> heading save
 * POST   /api/admin/offers              -> notun card (image optional)
 * PUT    /api/admin/offers/{offer}      -> card bodlano
 * DELETE /api/admin/offers/{offer}      -> card + chobi file muche
 * POST   /api/admin/offers/reorder      -> order bodlano (ids[])
 */
class OfferController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'status' => true,
            'data' => [
                'settings' => new OfferSettingResource(OfferSetting::current()),
                'offers' => OfferResource::collection(Offer::ordered()->get()),
                'icons' => Offer::ICONS,
                'limits' => [
                    'max_offers' => Offer::MAX_OFFERS,
                    'max_image_kb' => Offer::MAX_IMAGE_KB,
                    'min_image_width' => Offer::MIN_IMAGE_WIDTH,
                    'min_image_height' => Offer::MIN_IMAGE_HEIGHT,
                ],
            ],
        ]);
    }

    public function updateSettings(UpdateOfferSettingsRequest $request): JsonResponse
    {
        $data = $request->validated();

        $setting = DB::transaction(function () use ($data, $request) {
            $setting = OfferSetting::query()->lockForUpdate()->first() ?? new OfferSetting();

            $setting->fill([
                'label' => $data['label'] ?? null,
                'heading' => $data['heading'],
                'highlight' => $data['highlight'] ?? null,
                'subtitle' => $data['subtitle'] ?? null,
                'updated_by' => $request->user()->id,
            ])->save();

            return $setting;
        });

        return response()->json([
            'status' => true,
            'message' => 'Section heading saved successfully',
            'data' => new OfferSettingResource($setting),
        ]);
    }

    public function store(StoreOfferRequest $request): JsonResponse
    {
        if (Offer::count() >= Offer::MAX_OFFERS) {
            return $this->fail('You can add up to '.Offer::MAX_OFFERS.' services. Delete one first.');
        }

        // Random naame file save (user er deya naam use hoy na)
        $path = $request->hasFile('image')
            ? $request->file('image')->store(Offer::DIR, Offer::DISK)
            : null;

        try {
            $offer = DB::transaction(fn () => Offer::create([
                'title' => $request->input('title'),
                'icon' => $request->input('icon'),
                'link' => $request->input('link'),
                'text' => $request->input('text'),
                'image_path' => $path,
                'is_active' => $request->boolean('is_active', true),
                'sort_order' => (int) Offer::max('sort_order') + 1,
                'created_by' => $request->user()->id,
                'updated_by' => $request->user()->id,
            ]));
        } catch (Throwable $e) {
            // Database e save na hole upload kora file muche feli
            if ($path) {
                (new Offer())->deleteImageFile($path);
            }
            throw $e;
        }

        return response()->json([
            'status' => true,
            'message' => 'Service added successfully',
            'data' => new OfferResource($offer),
        ], 201);
    }

    public function update(UpdateOfferRequest $request, Offer $offer): JsonResponse
    {
        $oldPath = $offer->image_path;
        $newPath = $request->hasFile('image')
            ? $request->file('image')->store(Offer::DIR, Offer::DISK)
            : null;
        $removeImage = ! $newPath && $request->boolean('remove_image');

        try {
            DB::transaction(function () use ($request, $offer, $newPath, $removeImage) {
                $data = $request->safe()->only(['title', 'icon', 'link', 'text']);

                if ($request->has('is_active')) {
                    $data['is_active'] = $request->boolean('is_active');
                }
                if ($newPath) {
                    $data['image_path'] = $newPath;
                } elseif ($removeImage) {
                    $data['image_path'] = null;
                }
                $data['updated_by'] = $request->user()->id;

                $offer->update($data);
            });
        } catch (Throwable $e) {
            if ($newPath) {
                $offer->deleteImageFile($newPath);
            }
            throw $e;
        }

        // Save hoye gele tarpor purono chobi muchi
        if (($newPath || $removeImage) && $oldPath && $oldPath !== $newPath) {
            $offer->deleteImageFile($oldPath);
        }

        return response()->json([
            'status' => true,
            'message' => 'Service updated successfully',
            'data' => new OfferResource($offer->fresh()),
        ]);
    }

    public function destroy(Offer $offer): JsonResponse
    {
        $offer->delete(); // model event chobi file muche dey

        return response()->json([
            'status' => true,
            'message' => 'Service deleted successfully',
        ]);
    }

    public function reorder(ReorderOffersRequest $request): JsonResponse
    {
        $ids = array_map('intval', $request->input('ids'));
        $all = Offer::pluck('id')->map(fn ($id) => (int) $id)->all();

        sort($all);
        $check = $ids;
        sort($check);
        if ($check !== $all) {
            return $this->fail('Send the id of every service to change the order.');
        }

        DB::transaction(function () use ($ids) {
            foreach ($ids as $index => $id) {
                Offer::whereKey($id)->update(['sort_order' => $index + 1]);
            }
        });

        // update() query model event chalay na, tai nije cache muchi
        Cache::forget(OfferSetting::CACHE_KEY);

        return response()->json([
            'status' => true,
            'message' => 'Order saved',
            'data' => OfferResource::collection(Offer::ordered()->get()),
        ]);
    }

    private function fail(string $message, int $status = 422): JsonResponse
    {
        return response()->json(['status' => false, 'message' => $message], $status);
    }
}
