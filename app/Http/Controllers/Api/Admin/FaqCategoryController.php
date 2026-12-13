<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FaqCategoryRequest;
use App\Http\Requests\Admin\ReorderFaqRequest;
use App\Http\Resources\FaqCategoryResource;
use App\Models\FaqCategory;
use Illuminate\Http\JsonResponse;

/**
 * ADMIN > HOME PAGE > FAQ > CATEGORY
 * POST   /api/admin/faq/categories
 * PUT    /api/admin/faq/categories/{id}
 * DELETE /api/admin/faq/categories/{id}     (proshno thakle muchbe na)
 * POST   /api/admin/faq/categories/reorder  ids[]
 */
class FaqCategoryController extends Controller
{
    public function store(FaqCategoryRequest $request): JsonResponse
    {
        if (FaqCategory::count() >= FaqCategory::MAX_ITEMS) {
            return $this->fail('You can add up to '.FaqCategory::MAX_ITEMS.' categories.');
        }

        $category = FaqCategory::create([
            'name' => $request->validated()['name'],
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => FaqCategory::nextSortOrder(),
            'created_by' => $request->user()->id,
            'updated_by' => $request->user()->id,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Category added successfully',
            'data' => new FaqCategoryResource($this->withCount($category->id)),
        ], 201);
    }

    public function update(FaqCategoryRequest $request, int $id): JsonResponse
    {
        $category = FaqCategory::findOrFail($id);
        $data = $request->validated();

        $values = ['updated_by' => $request->user()->id];
        if (array_key_exists('name', $data)) {
            $values['name'] = $data['name'];
        }
        if ($request->has('is_active')) {
            $values['is_active'] = $request->boolean('is_active');
        }
        $category->update($values);

        return response()->json([
            'status' => true,
            'message' => 'Saved successfully',
            'data' => new FaqCategoryResource($this->withCount($category->id)),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $category = FaqCategory::withCount('faqs')->findOrFail($id);
        if ($category->faqs_count > 0) {
            return $this->fail('This category has '.$category->faqs_count.' question(s). Move or delete them first.');
        }
        $category->delete();

        return response()->json(['status' => true, 'message' => 'Category deleted']);
    }

    public function reorder(ReorderFaqRequest $request): JsonResponse
    {
        if (! FaqCategory::reorderTo($request->input('ids'))) {
            return $this->fail('Send the id of every category to change the order.');
        }

        return response()->json([
            'status' => true,
            'message' => 'Order saved',
            'data' => FaqCategoryResource::collection(FaqCategory::withCount('faqs')->ordered()->get()),
        ]);
    }

    private function withCount(int $id): FaqCategory
    {
        return FaqCategory::withCount('faqs')->findOrFail($id);
    }

    private function fail(string $message, int $status = 422): JsonResponse
    {
        return response()->json(['status' => false, 'message' => $message], $status);
    }
}
