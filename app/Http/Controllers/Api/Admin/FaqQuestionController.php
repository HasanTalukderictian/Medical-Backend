<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FaqQuestionRequest;
use App\Http\Requests\Admin\ReorderFaqRequest;
use App\Http\Resources\FaqResource;
use App\Models\Faq;
use Illuminate\Http\JsonResponse;

/**
 * ADMIN > HOME PAGE > FAQ > PROSHNO
 * POST   /api/admin/faq/questions
 * PUT    /api/admin/faq/questions/{id}
 * DELETE /api/admin/faq/questions/{id}
 * POST   /api/admin/faq/questions/reorder  ids[]
 */
class FaqQuestionController extends Controller
{
    public function store(FaqQuestionRequest $request): JsonResponse
    {
        if (Faq::count() >= Faq::MAX_ITEMS) {
            return $this->fail('You can add up to '.Faq::MAX_ITEMS.' questions.');
        }

        $data = $request->validated();
        $faq = Faq::create([
            'faq_category_id' => (int) $data['faq_category_id'],
            'question' => $data['question'],
            'answer' => $data['answer'],
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => Faq::nextSortOrder(),
            'created_by' => $request->user()->id,
            'updated_by' => $request->user()->id,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Question added successfully',
            'data' => new FaqResource($faq->fresh()),
        ], 201);
    }

    public function update(FaqQuestionRequest $request, int $id): JsonResponse
    {
        $faq = Faq::findOrFail($id);
        $data = $request->validated();

        $values = ['updated_by' => $request->user()->id];
        foreach (['faq_category_id', 'question', 'answer'] as $key) {
            if (array_key_exists($key, $data)) {
                $values[$key] = $key === 'faq_category_id' ? (int) $data[$key] : $data[$key];
            }
        }
        if ($request->has('is_active')) {
            $values['is_active'] = $request->boolean('is_active');
        }
        $faq->update($values);

        return response()->json([
            'status' => true,
            'message' => 'Saved successfully',
            'data' => new FaqResource($faq->fresh()),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        Faq::findOrFail($id)->delete();

        return response()->json(['status' => true, 'message' => 'Question deleted']);
    }

    public function reorder(ReorderFaqRequest $request): JsonResponse
    {
        if (! Faq::reorderTo($request->input('ids'))) {
            return $this->fail('Send the id of every question to change the order.');
        }

        return response()->json([
            'status' => true,
            'message' => 'Order saved',
            'data' => FaqResource::collection(Faq::ordered()->get()),
        ]);
    }

    private function fail(string $message, int $status = 422): JsonResponse
    {
        return response()->json(['status' => false, 'message' => $message], $status);
    }
}
