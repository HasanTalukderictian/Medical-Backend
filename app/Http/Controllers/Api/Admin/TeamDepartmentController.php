<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ReorderTeamRequest;
use App\Http\Requests\Admin\TeamDepartmentRequest;
use App\Http\Resources\TeamDepartmentResource;
use App\Models\TeamDepartment;
use App\Models\TeamSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * ADMIN > COMPANY > TEAM > DEPARTMENT (filter button)
 * POST   /api/admin/team/departments
 * PUT    /api/admin/team/departments/{department}
 * DELETE /api/admin/team/departments/{department}   (member ra thake, shudhu department faka hoy)
 * POST   /api/admin/team/departments/reorder
 */
class TeamDepartmentController extends Controller
{
    public function store(TeamDepartmentRequest $request): JsonResponse
    {
        if (TeamDepartment::count() >= TeamDepartment::MAX_DEPARTMENTS) {
            return $this->fail('You can add up to '.TeamDepartment::MAX_DEPARTMENTS.' departments.');
        }

        $item = TeamDepartment::create([
            'name' => $request->input('name'),
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => (int) TeamDepartment::max('sort_order') + 1,
            'created_by' => $request->user()->id,
            'updated_by' => $request->user()->id,
        ]);
        $item->loadCount('members');

        return response()->json([
            'status' => true,
            'message' => 'Department added successfully',
            'data' => new TeamDepartmentResource($item),
        ], 201);
    }

    public function update(TeamDepartmentRequest $request, TeamDepartment $department): JsonResponse
    {
        $data = ['updated_by' => $request->user()->id];
        if ($request->has('name')) {
            $data['name'] = $request->input('name');
        }
        if ($request->has('is_active')) {
            $data['is_active'] = $request->boolean('is_active');
        }
        $department->update($data);
        $department->loadCount('members');

        return response()->json([
            'status' => true,
            'message' => 'Department saved',
            'data' => new TeamDepartmentResource($department),
        ]);
    }

    public function destroy(TeamDepartment $department): JsonResponse
    {
        $department->delete(); // member der department_id nije null hoy (nullOnDelete)
        Cache::forget(TeamSetting::CACHE_KEY);

        return response()->json(['status' => true, 'message' => 'Department deleted']);
    }

    public function reorder(ReorderTeamRequest $request): JsonResponse
    {
        $ids = array_map('intval', $request->input('ids'));
        $all = TeamDepartment::pluck('id')->map(fn ($id) => (int) $id)->all();

        $check = $ids;
        sort($check);
        sort($all);
        if ($check !== $all) {
            return $this->fail('Send the id of every department to change the order.');
        }

        DB::transaction(function () use ($ids) {
            foreach ($ids as $i => $id) {
                TeamDepartment::whereKey($id)->update(['sort_order' => $i + 1]);
            }
        });
        Cache::forget(TeamSetting::CACHE_KEY);

        return response()->json([
            'status' => true,
            'message' => 'Order saved',
            'data' => TeamDepartmentResource::collection(TeamDepartment::ordered()->withCount('members')->get()),
        ]);
    }

    private function fail(string $message, int $status = 422): JsonResponse
    {
        return response()->json(['status' => false, 'message' => $message], $status);
    }
}
