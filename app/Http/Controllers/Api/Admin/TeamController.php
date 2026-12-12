<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateTeamSettingsRequest;
use App\Http\Resources\TeamDepartmentResource;
use App\Http\Resources\TeamMemberResource;
use App\Http\Resources\TeamSettingResource;
use App\Http\Resources\TeamValueResource;
use App\Models\TeamDepartment;
use App\Models\TeamMember;
use App\Models\TeamSetting;
use App\Models\TeamValue;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

/**
 * ADMIN > COMPANY > TEAM
 * GET /api/admin/team            -> lekha + shob leader/member/department/value (off gula o) + limits
 * PUT /api/admin/team/settings   -> page er heading / lekha save
 */
class TeamController extends Controller
{
    public function index(): JsonResponse
    {
        $people = TeamMember::ordered()->with('department')->get();

        return response()->json([
            'status' => true,
            'data' => [
                'settings' => new TeamSettingResource(TeamSetting::current()),
                'leaders' => TeamMemberResource::collection($people->where('type', 'leader')->values()),
                'members' => TeamMemberResource::collection($people->where('type', 'member')->values()),
                'departments' => TeamDepartmentResource::collection(TeamDepartment::ordered()->withCount('members')->get()),
                'values' => TeamValueResource::collection(TeamValue::ordered()->get()),
                'icons' => TeamValue::ICONS,
                'limits' => [
                    'max_leaders' => TeamMember::MAX_LEADERS,
                    'max_members' => TeamMember::MAX_MEMBERS,
                    'max_departments' => TeamDepartment::MAX_DEPARTMENTS,
                    'max_values' => TeamValue::MAX_VALUES,
                    'max_languages' => TeamMember::MAX_LANGUAGES,
                    'max_image_kb' => TeamMember::MAX_IMAGE_KB,
                    'min_image_size' => TeamMember::MIN_IMAGE_SIZE,
                ],
            ],
        ]);
    }

    public function updateSettings(UpdateTeamSettingsRequest $request): JsonResponse
    {
        $data = $request->validated();

        $setting = DB::transaction(function () use ($data, $request) {
            $setting = TeamSetting::query()->lockForUpdate()->first() ?? new TeamSetting();

            $values = [];
            foreach (TeamSetting::FIELDS as $key) {
                $v = $data[$key] ?? null;
                $values[$key] = $v === '' ? null : $v;
            }
            $values['updated_by'] = $request->user()->id;

            $setting->fill($values)->save();

            return $setting;
        });

        return response()->json([
            'status' => true,
            'message' => 'Page text saved successfully',
            'data' => new TeamSettingResource($setting),
        ]);
    }
}
