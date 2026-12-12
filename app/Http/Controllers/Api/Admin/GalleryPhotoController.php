<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GalleryBatchRequest;
use App\Http\Requests\Admin\GalleryPhotoRequest;
use App\Http\Requests\Admin\ReorderGalleryRequest;
use App\Http\Resources\GalleryCategoryResource;
use App\Http\Resources\GalleryPhotoResource;
use App\Models\GalleryPhoto;
use App\Models\GallerySetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Throwable;

/**
 * ADMIN > MEDIA > GALLERY > PHOTOS
 * POST   /api/admin/gallery/photos            (multipart) ek bar e ekta photo. Onek photo hole admin page ekta ekta kore pathay.
 * PUT    /api/admin/gallery/photos/{photo}    (chobi bodlale POST + _method=PUT)
 * DELETE /api/admin/gallery/photos/{photo}
 * POST   /api/admin/gallery/photos/reorder    ids[] (shob photo)
 * POST   /api/admin/gallery/photos/batch      ids[], action = show | hide | move | delete
 */
class GalleryPhotoController extends Controller
{
    public function store(GalleryPhotoRequest $request): JsonResponse
    {
        if (GalleryPhoto::count() >= GalleryPhoto::MAX_ITEMS) {
            return $this->fail('You can add up to '.GalleryPhoto::MAX_ITEMS.' photos. Delete some old photos first.');
        }

        $file = $request->file('image');
        [$path, $width, $height] = GalleryPhoto::storeImage($file);

        try {
            $title = (string) ($request->validated()['title'] ?? '');
            $photo = GalleryPhoto::create([
                'gallery_category_id' => (int) $request->input('gallery_category_id'),
                'title' => $title !== '' ? $title : GalleryPhoto::titleFromFile($file),
                'image_path' => $path,
                'width' => $width,
                'height' => $height,
                'is_active' => $request->boolean('is_active', true),
                'sort_order' => GalleryPhoto::firstSortOrder(),
                'created_by' => $request->user()->id,
                'updated_by' => $request->user()->id,
            ]);
        } catch (Throwable $e) {
            GallerySetting::deleteFile($path);
            throw $e;
        }

        return response()->json([
            'status' => true,
            'message' => 'Photo added successfully',
            'data' => new GalleryPhotoResource($photo->fresh('category')),
        ], 201);
    }

    public function update(GalleryPhotoRequest $request, GalleryPhoto $photo): JsonResponse
    {
        $data = $request->validated();
        $values = ['updated_by' => $request->user()->id];
        if (array_key_exists('title', $data)) {
            $values['title'] = $data['title'];
        }
        if (array_key_exists('gallery_category_id', $data)) {
            $values['gallery_category_id'] = (int) $data['gallery_category_id'];
        }
        if ($request->has('is_active')) {
            $values['is_active'] = $request->boolean('is_active');
        }

        $oldPath = null;
        $newPath = null;
        if ($request->hasFile('image')) {
            [$newPath, $width, $height] = GalleryPhoto::storeImage($request->file('image'));
            $oldPath = $photo->image_path;
            $values['image_path'] = $newPath;
            $values['width'] = $width;
            $values['height'] = $height;
        }

        try {
            $photo->update($values);
        } catch (Throwable $e) {
            GallerySetting::deleteFile($newPath);
            throw $e;
        }

        // Save hoye gele purono chobi muche dei
        GallerySetting::deleteFile($oldPath);

        return response()->json([
            'status' => true,
            'message' => 'Saved successfully',
            'data' => new GalleryPhotoResource($photo->fresh('category')),
        ]);
    }

    public function destroy(GalleryPhoto $photo): JsonResponse
    {
        $path = $photo->image_path;
        $photo->delete();
        GallerySetting::deleteFile($path);

        return response()->json(['status' => true, 'message' => 'Deleted successfully']);
    }

    public function reorder(ReorderGalleryRequest $request): JsonResponse
    {
        if (! GalleryPhoto::reorderTo($request->input('ids'))) {
            return $this->fail('Send the id of every photo to change the order.');
        }

        return response()->json([
            'status' => true,
            'message' => 'Order saved',
            'data' => GalleryPhotoResource::collection(GalleryPhoto::with('category')->ordered()->get()),
        ]);
    }

    /** Onek photo ekshathe: show / hide / onno category te / delete */
    public function batch(GalleryBatchRequest $request): JsonResponse
    {
        $ids = array_map('intval', $request->input('ids'));
        $photos = GalleryPhoto::whereIn('id', $ids)->get();

        if ($photos->count() !== count($ids)) {
            return $this->fail('Some of the selected photos no longer exist. Reload the page and try again.');
        }

        $action = $request->input('action');
        $userId = $request->user()->id;
        $paths = [];

        DB::transaction(function () use ($action, $ids, $photos, $request, $userId, &$paths) {
            $query = GalleryPhoto::whereIn('id', $ids);
            if ($action === 'show' || $action === 'hide') {
                $query->update(['is_active' => $action === 'show', 'updated_by' => $userId]);
            } elseif ($action === 'move') {
                $query->update(['gallery_category_id' => (int) $request->input('gallery_category_id'), 'updated_by' => $userId]);
            } else {
                $paths = $photos->pluck('image_path')->all();
                $query->delete();
            }
        });

        // Ekshathe update e model event chole na, tai cache nijei muchi
        Cache::forget(GallerySetting::CACHE_KEY);
        foreach ($paths as $path) {
            GallerySetting::deleteFile($path);
        }

        $count = count($ids);
        $word = $count === 1 ? 'photo' : 'photos';
        $done = [
            'show' => "{$count} {$word} shown on the website",
            'hide' => "{$count} {$word} hidden",
            'move' => "{$count} {$word} moved",
            'delete' => "{$count} {$word} deleted",
        ];

        return response()->json([
            'status' => true,
            'message' => $done[$action],
            'data' => [
                'photos' => GalleryPhotoResource::collection(GalleryPhoto::with('category')->ordered()->get()),
                'categories' => GalleryCategoryResource::collection(GalleryController::categoriesWithCounts()),
            ],
        ]);
    }

    private function fail(string $message, int $status = 422): JsonResponse
    {
        return response()->json(['status' => false, 'message' => $message], $status);
    }
}
