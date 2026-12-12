<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AboutStatRequest;
use App\Http\Requests\Admin\ReorderAboutRequest;
use App\Http\Resources\AboutStatResource;
use App\Models\AboutStat;
use Illuminate\Http\JsonResponse;

/**
 * ADMIN > COMPANY > ABOUT US > NUMBERS ("5000+ Patients Assisted")
 * POST   /api/admin/about/stats
 * PUT    /api/admin/about/stats/{stat}
 * DELETE /api/admin/about/stats/{stat}
 * POST   /api/admin/about/stats/reorder   ids[]
 */
class AboutStatController extends Controller
{
    private const FIELDS = ['value', 'suffix', 'label'];

    public function store(AboutStatRequest $request): JsonResponse
    {
        if (AboutStat::count() >= AboutStat::MAX_ITEMS) {
            return $this->fail('You can add up to '.AboutStat::MAX_ITEMS.' numbers.');
        }

        $item = AboutStat::create([
            ...$request->safe()->only(self::FIELDS),
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => AboutStat::nextSortOrder(),
            'created_by' => $request->user()->id,
            'updated_by' => $request->user()->id,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Number added successfully',
            'data' => new AboutStatResource($item),
        ], 201);
    }

    public function update(AboutStatRequest $request, AboutStat $stat): JsonResponse
    {
        $data = $request->safe()->only(self::FIELDS);
        if ($request->has('is_active')) {
            $data['is_active'] = $request->boolean('is_active');
        }
        $data['updated_by'] = $request->user()->id;
        $stat->update($data);

        return response()->json([
            'status' => true,
            'message' => 'Saved successfully',
            'data' => new AboutStatResource($stat),
        ]);
    }

    public function destroy(AboutStat $stat): JsonResponse
    {
        $stat->delete();

        return response()->json(['status' => true, 'message' => 'Deleted successfully']);
    }

    public function reorder(ReorderAboutRequest $request): JsonResponse
    {
        if (! AboutStat::reorderTo($request->input('ids'))) {
            return $this->fail('Send the id of every number to change the order.');
        }

        return response()->json([
            'status' => true,
            'message' => 'Order saved',
            'data' => AboutStatResource::collection(AboutStat::ordered()->get()),
        ]);
    }

    private function fail(string $message, int $status = 422): JsonResponse
    {
        return response()->json(['status' => false, 'message' => $message], $status);
    }
}
