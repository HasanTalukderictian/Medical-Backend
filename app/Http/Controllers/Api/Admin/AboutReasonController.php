<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AboutReasonRequest;
use App\Http\Requests\Admin\ReorderAboutRequest;
use App\Http\Resources\AboutReasonResource;
use App\Models\AboutReason;
use Illuminate\Http\JsonResponse;

/**
 * ADMIN > COMPANY > ABOUT US > WHY CHOOSE US cards
 * POST   /api/admin/about/reasons
 * PUT    /api/admin/about/reasons/{reason}
 * DELETE /api/admin/about/reasons/{reason}
 * POST   /api/admin/about/reasons/reorder   ids[]
 */
class AboutReasonController extends Controller
{
    private const FIELDS = ['icon', 'title', 'text'];

    public function store(AboutReasonRequest $request): JsonResponse
    {
        if (AboutReason::count() >= AboutReason::MAX_ITEMS) {
            return $this->fail('You can add up to '.AboutReason::MAX_ITEMS.' reasons.');
        }

        $item = AboutReason::create([
            ...$request->safe()->only(self::FIELDS),
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => AboutReason::nextSortOrder(),
            'created_by' => $request->user()->id,
            'updated_by' => $request->user()->id,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Reason added successfully',
            'data' => new AboutReasonResource($item),
        ], 201);
    }

    public function update(AboutReasonRequest $request, AboutReason $reason): JsonResponse
    {
        $data = $request->safe()->only(self::FIELDS);
        if ($request->has('is_active')) {
            $data['is_active'] = $request->boolean('is_active');
        }
        $data['updated_by'] = $request->user()->id;
        $reason->update($data);

        return response()->json([
            'status' => true,
            'message' => 'Saved successfully',
            'data' => new AboutReasonResource($reason),
        ]);
    }

    public function destroy(AboutReason $reason): JsonResponse
    {
        $reason->delete();

        return response()->json(['status' => true, 'message' => 'Deleted successfully']);
    }

    public function reorder(ReorderAboutRequest $request): JsonResponse
    {
        if (! AboutReason::reorderTo($request->input('ids'))) {
            return $this->fail('Send the id of every reason to change the order.');
        }

        return response()->json([
            'status' => true,
            'message' => 'Order saved',
            'data' => AboutReasonResource::collection(AboutReason::ordered()->get()),
        ]);
    }

    private function fail(string $message, int $status = 422): JsonResponse
    {
        return response()->json(['status' => false, 'message' => $message], $status);
    }
}
