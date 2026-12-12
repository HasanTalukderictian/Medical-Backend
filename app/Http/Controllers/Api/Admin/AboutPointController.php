<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AboutPointRequest;
use App\Http\Requests\Admin\ReorderAboutRequest;
use App\Http\Resources\AboutPointResource;
use App\Models\AboutPoint;
use Illuminate\Http\JsonResponse;

/**
 * ADMIN > COMPANY > ABOUT US > OUR STORY POINTS (tick deya line)
 * POST   /api/admin/about/points
 * PUT    /api/admin/about/points/{point}
 * DELETE /api/admin/about/points/{point}
 * POST   /api/admin/about/points/reorder   ids[]
 */
class AboutPointController extends Controller
{
    private const FIELDS = ['text'];

    public function store(AboutPointRequest $request): JsonResponse
    {
        if (AboutPoint::count() >= AboutPoint::MAX_ITEMS) {
            return $this->fail('You can add up to '.AboutPoint::MAX_ITEMS.' story points.');
        }

        $item = AboutPoint::create([
            ...$request->safe()->only(self::FIELDS),
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => AboutPoint::nextSortOrder(),
            'created_by' => $request->user()->id,
            'updated_by' => $request->user()->id,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Story point added successfully',
            'data' => new AboutPointResource($item),
        ], 201);
    }

    public function update(AboutPointRequest $request, AboutPoint $point): JsonResponse
    {
        $data = $request->safe()->only(self::FIELDS);
        if ($request->has('is_active')) {
            $data['is_active'] = $request->boolean('is_active');
        }
        $data['updated_by'] = $request->user()->id;
        $point->update($data);

        return response()->json([
            'status' => true,
            'message' => 'Saved successfully',
            'data' => new AboutPointResource($point),
        ]);
    }

    public function destroy(AboutPoint $point): JsonResponse
    {
        $point->delete();

        return response()->json(['status' => true, 'message' => 'Deleted successfully']);
    }

    public function reorder(ReorderAboutRequest $request): JsonResponse
    {
        if (! AboutPoint::reorderTo($request->input('ids'))) {
            return $this->fail('Send the id of every story point to change the order.');
        }

        return response()->json([
            'status' => true,
            'message' => 'Order saved',
            'data' => AboutPointResource::collection(AboutPoint::ordered()->get()),
        ]);
    }

    private function fail(string $message, int $status = 422): JsonResponse
    {
        return response()->json(['status' => false, 'message' => $message], $status);
    }
}
