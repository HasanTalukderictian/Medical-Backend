<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ReorderSisterRequest;
use App\Http\Requests\Admin\SisterValueRequest;
use App\Http\Resources\SisterValueResource;
use App\Models\SisterValue;
use Illuminate\Http\JsonResponse;

/**
 * ADMIN > COMPANY > SISTER CONCERNS > "OUR VALUES" cards
 * POST   /api/admin/sister-concerns/values
 * PUT    /api/admin/sister-concerns/values/{value}
 * DELETE /api/admin/sister-concerns/values/{value}
 * POST   /api/admin/sister-concerns/values/reorder   ids[]
 */
class SisterValueController extends Controller
{
    private const FIELDS = ['icon', 'title', 'text'];

    public function store(SisterValueRequest $request): JsonResponse
    {
        if (SisterValue::count() >= SisterValue::MAX_ITEMS) {
            return $this->fail('You can add up to '.SisterValue::MAX_ITEMS.' values.');
        }

        $values = $request->safe()->only(self::FIELDS);
        $values['is_active'] = $request->boolean('is_active', true);
        $values['sort_order'] = SisterValue::nextSortOrder();
        $values['created_by'] = $request->user()->id;
        $values['updated_by'] = $request->user()->id;

        $item = SisterValue::create($values);

        return response()->json([
            'status' => true,
            'message' => 'Value added successfully',
            'data' => new SisterValueResource($item->fresh()),
        ], 201);
    }

    public function update(SisterValueRequest $request, SisterValue $value): JsonResponse
    {
        $values = $request->safe()->only(self::FIELDS);
        if ($request->has('is_active')) {
            $values['is_active'] = $request->boolean('is_active');
        }
        $values['updated_by'] = $request->user()->id;
        $value->update($values);

        return response()->json([
            'status' => true,
            'message' => 'Saved successfully',
            'data' => new SisterValueResource($value->fresh()),
        ]);
    }

    public function destroy(SisterValue $value): JsonResponse
    {
        $value->delete();

        return response()->json(['status' => true, 'message' => 'Deleted successfully']);
    }

    public function reorder(ReorderSisterRequest $request): JsonResponse
    {
        if (! SisterValue::reorderTo($request->input('ids'))) {
            return $this->fail('Send the id of every value to change the order.');
        }

        return response()->json([
            'status' => true,
            'message' => 'Order saved',
            'data' => SisterValueResource::collection(SisterValue::ordered()->get()),
        ]);
    }

    private function fail(string $message, int $status = 422): JsonResponse
    {
        return response()->json(['status' => false, 'message' => $message], $status);
    }
}
