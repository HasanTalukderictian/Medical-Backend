<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TeamDepartmentResource;
use App\Http\Resources\TeamMemberResource;
use App\Http\Resources\TeamSettingResource;
use App\Http\Resources\TeamValueResource;
use App\Models\TeamDepartment;
use App\Models\TeamMember;
use App\Models\TeamSetting;
use App\Models\TeamValue;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/**
 * WEBSITE (public, login lage na)
 * GET /api/team  -> lekha + leader + department + member + values (shudhu active, order onujayi)
 * Department off thakle oi filter button dekhay na, kintu member ra "Everyone" e thake.
 */
class TeamController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $data = Cache::rememberForever(TeamSetting::CACHE_KEY, function () use ($request) {
            $departments = TeamDepartment::where('is_active', true)->ordered()->get();
            $activeIds = $departments->pluck('id')->all();

            $people = TeamMember::active()->ordered()->with('department')->get();

            // Off kora department member theke shoriye dei
            $people->each(function (TeamMember $m) use ($activeIds) {
                if ($m->department_id && ! in_array($m->department_id, $activeIds, true)) {
                    $m->setRelation('department', null);
                }
            });

            $leaders = $people->where('type', 'leader')->values();
            $members = $people->where('type', 'member')->values();

            return [
                'settings' => (new TeamSettingResource(TeamSetting::current()))->resolve($request),
                'leaders' => TeamMemberResource::collection($leaders)->resolve($request),
                'departments' => TeamDepartmentResource::collection($departments)->resolve($request),
                'members' => TeamMemberResource::collection($members)->resolve($request),
                'values' => TeamValueResource::collection(TeamValue::where('is_active', true)->ordered()->get())->resolve($request),
                'total' => $people->count(),
            ];
        });

        return response()
            ->json(['status' => true, 'data' => $data])
            ->header('Cache-Control', 'no-cache, must-revalidate');
    }
}
