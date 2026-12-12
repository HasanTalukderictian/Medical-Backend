<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ReorderSisterRequest;
use App\Http\Requests\Admin\SisterStatRequest;
use App\Http\Resources\SisterStatResource;
use App\Models\SisterStat;
use Illuminate\Http\JsonResponse;

/**
 * ADMIN > COMPANY > SISTER CONCERNS > NUMBERS ("50K+ Happy customers")
 * POST   /api/admin/sister-concerns/stats
 * PUT    /api/admin/sister-concerns/stats/{stat}
 * DELETE /api/admin/sister-concerns/stats/{stat}
 * POST   /api/admin/sister-concerns/stats/reorder   ids[]
 */
class SisterStatController extends Controller
{
    private const FIELDS = ['value', 'suffix', 'label'];

    public function store(SisterStatRequest $request): JsonResponse
    {
        if (SisterStat::count() >= SisterStat::MAX_ITEMS) {
            return $this->fail('You can add up to '.SisterStat::MAX_ITEMS.' numbers.');
        }

        $values = $request->safe()->only(self::FIELDS);
        $values['value'] = (int) ($values['value'] ?? 0);
        $values['auto_count'] = $request->boolean('auto_count');
        $values['is_active'] = $request->boolean('is_active', true);
        $values['sort_order'] = SisterStat::nextSortOrder();
        $values['created_by'] = $request->user()->id;
        $values['updated_by'] = $request->user()->id;

        $item = SisterStat::create($values);

        return response()->json([
            'status' => true,
            'message' => 'Number added successfully',
            'data' => new SisterStatResource($item->fresh()),
        ], 201);
    }

    public function update(SisterStatRequest $request, SisterStat $stat): JsonResponse
    {
        $values = $request->safe()->only(self::FIELDS);
        if (array_key_exists('value', $values) && $values['value'] === null) {
            $values['value'] = 0;
        }
        if ($request->has('auto_count')) {
            $values['auto_count'] = $request->boolean('auto_count');
        }
        if ($request->has('is_active')) {
            $values['is_active'] = $request->boolean('is_active');
        }
        $values['updated_by'] = $request->user()->id;
        $stat->update($values);

        return response()->json([
            'status' => true,
            'message' => 'Saved successfully',
            'data' => new SisterStatResource($stat->fresh()),
        ]);
    }

    public function destroy(SisterStat $stat): JsonResponse
    {
        $stat->delete();

        return response()->json(['status' => true, 'message' => 'Deleted successfully']);
    }

    public function reorder(ReorderSisterRequest $request): JsonResponse
    {
        if (! SisterStat::reorderTo($request->input('ids'))) {
            return $this->fail('Send the id of every number to change the order.');
        }

        return response()->json([
            'status' => true,
            'message' => 'Order saved',
            'data' => SisterStatResource::collection(SisterStat::ordered()->get()),
        ]);
    }

    private function fail(string $message, int $status = 422): JsonResponse
    {
        return response()->json(['status' => false, 'message' => $message], $status);
    }
}
