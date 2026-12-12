<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ReorderTeamRequest;
use App\Http\Requests\Admin\TeamValueRequest;
use App\Http\Resources\TeamValueResource;
use App\Models\TeamSetting;
use App\Models\TeamValue;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * ADMIN > COMPANY > TEAM > VALUES ("What every team member promises")
 * POST   /api/admin/team/values
 * PUT    /api/admin/team/values/{value}
 * DELETE /api/admin/team/values/{value}
 * POST   /api/admin/team/values/reorder
 */
class TeamValueController extends Controller
{
    public function store(TeamValueRequest $request): JsonResponse
    {
        if (TeamValue::count() >= TeamValue::MAX_VALUES) {
            return $this->fail('You can add up to '.TeamValue::MAX_VALUES.' promises.');
        }

        $item = TeamValue::create([
            'icon' => $request->input('icon'),
            'title' => $request->input('title'),
            'text' => $request->input('text'),
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => (int) TeamValue::max('sort_order') + 1,
            'created_by' => $request->user()->id,
            'updated_by' => $request->user()->id,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Promise added successfully',
            'data' => new TeamValueResource($item),
        ], 201);
    }

    public function update(TeamValueRequest $request, TeamValue $value): JsonResponse
    {
        $data = $request->safe()->only(['icon', 'title', 'text']);
        if ($request->has('is_active')) {
            $data['is_active'] = $request->boolean('is_active');
        }
        $data['updated_by'] = $request->user()->id;
        $value->update($data);

        return response()->json([
            'status' => true,
            'message' => 'Promise saved',
            'data' => new TeamValueResource($value),
        ]);
    }

    public function destroy(TeamValue $value): JsonResponse
    {
        $value->delete();

        return response()->json(['status' => true, 'message' => 'Promise deleted']);
    }

    public function reorder(ReorderTeamRequest $request): JsonResponse
    {
        $ids = array_map('intval', $request->input('ids'));
        $all = TeamValue::pluck('id')->map(fn ($id) => (int) $id)->all();

        $check = $ids;
        sort($check);
        sort($all);
        if ($check !== $all) {
            return $this->fail('Send the id of every promise to change the order.');
        }

        DB::transaction(function () use ($ids) {
            foreach ($ids as $i => $id) {
                TeamValue::whereKey($id)->update(['sort_order' => $i + 1]);
            }
        });
        Cache::forget(TeamSetting::CACHE_KEY);

        return response()->json([
            'status' => true,
            'message' => 'Order saved',
            'data' => TeamValueResource::collection(TeamValue::ordered()->get()),
        ]);
    }

    private function fail(string $message, int $status = 422): JsonResponse
    {
        return response()->json(['status' => false, 'message' => $message], $status);
    }
}
