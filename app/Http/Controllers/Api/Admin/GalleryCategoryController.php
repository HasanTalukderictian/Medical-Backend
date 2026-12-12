<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GalleryCategoryRequest;
use App\Http\Requests\Admin\ReorderGalleryRequest;
use App\Http\Resources\GalleryCategoryResource;
use App\Models\GalleryCategory;
use Illuminate\Http\JsonResponse;

/**
 * ADMIN > MEDIA > GALLERY > CATEGORIES
 * POST   /api/admin/gallery/categories
 * PUT    /api/admin/gallery/categories/{category}
 * DELETE /api/admin/gallery/categories/{category}   (bhitore photo thakle hobe na)
 * POST   /api/admin/gallery/categories/reorder      ids[]
 */
class GalleryCategoryController extends Controller
{
    public function store(GalleryCategoryRequest $request): JsonResponse
    {
        if (GalleryCategory::count() >= GalleryCategory::MAX_ITEMS) {
            return $this->fail('You can add up to '.GalleryCategory::MAX_ITEMS.' categories.');
        }

        $name = $request->validated()['name'];
        $category = GalleryCategory::create([
            'name' => $name,
            'slug' => GalleryCategory::uniqueSlug($name),
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => GalleryCategory::nextSortOrder(),
            'created_by' => $request->user()->id,
            'updated_by' => $request->user()->id,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Category added successfully',
            'data' => new GalleryCategoryResource($this->withCounts($category)),
        ], 201);
    }

    public function update(GalleryCategoryRequest $request, GalleryCategory $category): JsonResponse
    {
        $data = $request->validated();
        $values = ['updated_by' => $request->user()->id];
        if (array_key_exists('name', $data) && $data['name'] !== $category->name) {
            $values['name'] = $data['name'];
            $values['slug'] = GalleryCategory::uniqueSlug($data['name'], $category->id);
        }
        if ($request->has('is_active')) {
            $values['is_active'] = $request->boolean('is_active');
        }
        $category->update($values);

        return response()->json([
            'status' => true,
            'message' => 'Saved successfully',
            'data' => new GalleryCategoryResource($this->withCounts($category)),
        ]);
    }

    public function destroy(GalleryCategory $category): JsonResponse
    {
        $count = $category->photos()->count();
        if ($count > 0) {
            $msg = $count === 1
                ? 'This category has 1 photo. Move it to another category or delete it first.'
                : "This category has {$count} photos. Move them to another category or delete them first.";

            return $this->fail($msg);
        }

        $category->delete();

        return response()->json(['status' => true, 'message' => 'Deleted successfully']);
    }

    public function reorder(ReorderGalleryRequest $request): JsonResponse
    {
        if (! GalleryCategory::reorderTo($request->input('ids'))) {
            return $this->fail('Send the id of every category to change the order.');
        }

        return response()->json([
            'status' => true,
            'message' => 'Order saved',
            'data' => GalleryCategoryResource::collection(GalleryController::categoriesWithCounts()),
        ]);
    }

    private function withCounts(GalleryCategory $category): GalleryCategory
    {
        return GalleryCategory::withCount([
            'photos',
            'photos as active_photos_count' => function ($q) {
                $q->where('is_active', true);
            },
        ])->findOrFail($category->id);
    }

    private function fail(string $message, int $status = 422): JsonResponse
    {
        return response()->json(['status' => false, 'message' => $message], $status);
    }
}
