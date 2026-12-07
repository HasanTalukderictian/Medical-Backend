<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ReorderBannerSlidesRequest;
use App\Http\Requests\Admin\StoreBannerSlideRequest;
use App\Http\Requests\Admin\UpdateBannerSlideRequest;
use App\Http\Resources\BannerSlideResource;
use App\Models\BannerSetting;
use App\Models\BannerSlide;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Throwable;

/**
 * ADMIN > HOME > BANNER (slide er chobi)
 * POST   /api/admin/banner/slides            -> notun slide (image upload)
 * PUT    /api/admin/banner/slides/{slide}    -> chobi / alt / active bodlano
 * DELETE /api/admin/banner/slides/{slide}    -> slide + chobi file muche
 * POST   /api/admin/banner/slides/reorder    -> order bodlano (ids[])
 */
class BannerSlideController extends Controller
{
    public function store(StoreBannerSlideRequest $request): JsonResponse
    {
        if (BannerSlide::count() >= BannerSlide::MAX_SLIDES) {
            return $this->fail('You can add up to '.BannerSlide::MAX_SLIDES.' slides. Delete one first.');
        }

        // Random naame file save (user er deya naam use hoy na)
        $path = $request->file('image')->store(BannerSlide::DIR, BannerSlide::DISK);

        try {
            $slide = DB::transaction(fn () => BannerSlide::create([
                'image_path' => $path,
                'alt_text' => $request->input('alt_text'),
                'is_active' => $request->boolean('is_active', true),
                'sort_order' => (int) BannerSlide::max('sort_order') + 1,
                'created_by' => $request->user()->id,
            ]));
        } catch (Throwable $e) {
            // Database e save na hole upload kora file muche feli
            (new BannerSlide())->deleteImageFile($path);
            throw $e;
        }

        return response()->json([
            'status' => true,
            'message' => 'Slide added successfully',
            'data' => new BannerSlideResource($slide),
        ], 201);
    }

    public function update(UpdateBannerSlideRequest $request, BannerSlide $slide): JsonResponse
    {
        // Shesh active slide ke off kora jabe na (website e banner faka hoye jabe)
        if ($request->has('is_active') && ! $request->boolean('is_active') && $slide->is_active && $this->activeCount() <= 1) {
            return $this->fail('At least one slide must stay active.');
        }

        $oldPath = $slide->image_path;
        $newPath = $request->hasFile('image')
            ? $request->file('image')->store(BannerSlide::DIR, BannerSlide::DISK)
            : null;

        try {
            DB::transaction(function () use ($request, $slide, $newPath) {
                $data = [];
                if ($request->has('alt_text')) {
                    $data['alt_text'] = $request->input('alt_text');
                }
                if ($request->has('is_active')) {
                    $data['is_active'] = $request->boolean('is_active');
                }
                if ($newPath) {
                    $data['image_path'] = $newPath;
                }
                $slide->update($data);
            });
        } catch (Throwable $e) {
            if ($newPath) {
                $slide->deleteImageFile($newPath);
            }
            throw $e;
        }

        // Save hoye gele tarpor purono chobi muchi
        if ($newPath && $oldPath !== $newPath) {
            $slide->deleteImageFile($oldPath);
        }

        return response()->json([
            'status' => true,
            'message' => 'Slide updated successfully',
            'data' => new BannerSlideResource($slide->fresh()),
        ]);
    }

    public function destroy(BannerSlide $slide): JsonResponse
    {
        if ($slide->is_active && $this->activeCount() <= 1) {
            return $this->fail('This is the only active slide. Add or turn on another slide first.');
        }

        $slide->delete(); // model event chobi file muche dey

        return response()->json([
            'status' => true,
            'message' => 'Slide deleted successfully',
        ]);
    }

    public function reorder(ReorderBannerSlidesRequest $request): JsonResponse
    {
        $ids = array_map('intval', $request->input('ids'));
        $all = BannerSlide::pluck('id')->map(fn ($id) => (int) $id)->all();

        sort($all);
        $check = $ids;
        sort($check);
        if ($check !== $all) {
            return $this->fail('Send the id of every slide to change the order.');
        }

        DB::transaction(function () use ($ids) {
            foreach ($ids as $index => $id) {
                BannerSlide::whereKey($id)->update(['sort_order' => $index + 1]);
            }
        });

        // update() query model event chalay na, tai nije cache muchi
        Cache::forget(BannerSetting::CACHE_KEY);

        return response()->json([
            'status' => true,
            'message' => 'Slide order saved',
            'data' => BannerSlideResource::collection(BannerSlide::ordered()->get()),
        ]);
    }

    /* ---------------------------- helpers ---------------------------- */

    private function activeCount(): int
    {
        return BannerSlide::active()->count();
    }

    private function fail(string $message, int $status = 422): JsonResponse
    {
        return response()->json(['status' => false, 'message' => $message], $status);
    }
}
