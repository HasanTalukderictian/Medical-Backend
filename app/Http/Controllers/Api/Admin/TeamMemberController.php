<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ReorderTeamRequest;
use App\Http\Requests\Admin\TeamMemberRequest;
use App\Http\Resources\TeamMemberResource;
use App\Models\TeamMember;
use App\Models\TeamSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Throwable;

/**
 * ADMIN > COMPANY > TEAM > LEADER / MEMBER
 * POST   /api/admin/team/members              notun (photo optional)
 * PUT    /api/admin/team/members/{member}     bodlano
 * DELETE /api/admin/team/members/{member}     muche (photo file o)
 * POST   /api/admin/team/members/reorder      ids[] + type
 */
class TeamMemberController extends Controller
{
    /** Leader hole bio/quote rakhe, department rakhe na. Member hole ulta. */
    private function shape(array $data, string $type): array
    {
        if ($type === 'leader') {
            $data['department_id'] = null;
        } else {
            $data['bio'] = null;
            $data['quote'] = null;
        }

        return $data;
    }

    public function store(TeamMemberRequest $request): JsonResponse
    {
        $type = $request->input('type');

        if (TeamMember::ofType($type)->count() >= TeamMember::maxFor($type)) {
            $who = $type === 'leader' ? 'leaders' : 'team members';

            return $this->fail('You can add up to '.TeamMember::maxFor($type).' '.$who.'. Delete one first.');
        }

        $path = $request->hasFile('photo')
            ? $request->file('photo')->store(TeamMember::DIR, TeamMember::DISK)
            : null;

        try {
            $item = DB::transaction(function () use ($request, $type, $path) {
                $data = $this->shape([
                    'type' => $type,
                    'name' => $request->input('name'),
                    'role' => $request->input('role'),
                    'department_id' => $request->input('department_id') ?: null,
                    'city' => $request->input('city') ?: null,
                    'bio' => $request->input('bio') ?: null,
                    'quote' => $request->input('quote') ?: null,
                    'languages' => $request->input('languages', []),
                    'email' => $request->input('email') ?: null,
                    'linkedin' => $request->input('linkedin') ?: null,
                    'photo_path' => $path,
                    'is_active' => $request->boolean('is_active', true),
                    'sort_order' => (int) TeamMember::ofType($type)->max('sort_order') + 1,
                    'created_by' => $request->user()->id,
                    'updated_by' => $request->user()->id,
                ], $type);

                return TeamMember::create($data);
            });
        } catch (Throwable $e) {
            if ($path) {
                (new TeamMember())->deletePhotoFile($path);
            }
            throw $e;
        }

        return response()->json([
            'status' => true,
            'message' => $type === 'leader' ? 'Leader added successfully' : 'Team member added successfully',
            'data' => new TeamMemberResource($item->load('department')),
        ], 201);
    }

    public function update(TeamMemberRequest $request, TeamMember $member): JsonResponse
    {
        $type = $request->input('type', $member->type);

        // Member theke leader (ba ulta) korle oi list e jayga ache kina
        if ($type !== $member->type && TeamMember::ofType($type)->count() >= TeamMember::maxFor($type)) {
            return $this->fail('The '.($type === 'leader' ? 'leader' : 'team member').' list is full. Delete one first.');
        }

        $oldPath = $member->photo_path;
        $newPath = $request->hasFile('photo')
            ? $request->file('photo')->store(TeamMember::DIR, TeamMember::DISK)
            : null;
        $removePhoto = ! $newPath && $request->boolean('remove_photo');

        try {
            DB::transaction(function () use ($request, $member, $type, $newPath, $removePhoto) {
                $data = [];
                foreach (['name', 'role'] as $key) {
                    if ($request->has($key)) {
                        $data[$key] = $request->input($key);
                    }
                }
                foreach (['department_id', 'city', 'bio', 'quote', 'email', 'linkedin'] as $key) {
                    if ($request->has($key)) {
                        $data[$key] = $request->input($key) ?: null;
                    }
                }
                if ($request->has('languages')) {
                    $data['languages'] = $request->input('languages', []);
                }
                if ($request->has('is_active')) {
                    $data['is_active'] = $request->boolean('is_active');
                }
                if ($type !== $member->type) {
                    $data['type'] = $type;
                    $data['sort_order'] = (int) TeamMember::ofType($type)->max('sort_order') + 1;
                    $data = $this->shape($data, $type);
                } elseif ($type === 'leader' && array_key_exists('department_id', $data)) {
                    $data['department_id'] = null;
                }
                if ($newPath) {
                    $data['photo_path'] = $newPath;
                } elseif ($removePhoto) {
                    $data['photo_path'] = null;
                }
                $data['updated_by'] = $request->user()->id;

                $member->update($data);
            });
        } catch (Throwable $e) {
            if ($newPath) {
                $member->deletePhotoFile($newPath);
            }
            throw $e;
        }

        if (($newPath || $removePhoto) && $oldPath && $oldPath !== $newPath) {
            $member->deletePhotoFile($oldPath);
        }

        return response()->json([
            'status' => true,
            'message' => 'Saved successfully',
            'data' => new TeamMemberResource($member->fresh()->load('department')),
        ]);
    }

    public function destroy(TeamMember $member): JsonResponse
    {
        $member->delete(); // model event photo muche dey

        return response()->json(['status' => true, 'message' => 'Deleted successfully']);
    }

    public function reorder(ReorderTeamRequest $request): JsonResponse
    {
        $type = $request->input('type', 'member');
        $ids = array_map('intval', $request->input('ids'));
        $all = TeamMember::ofType($type)->pluck('id')->map(fn ($id) => (int) $id)->all();

        $check = $ids;
        sort($check);
        sort($all);
        if ($check !== $all) {
            return $this->fail('Send the id of every '.($type === 'leader' ? 'leader' : 'team member').' to change the order.');
        }

        DB::transaction(function () use ($ids) {
            foreach ($ids as $i => $id) {
                TeamMember::whereKey($id)->update(['sort_order' => $i + 1]);
            }
        });
        Cache::forget(TeamSetting::CACHE_KEY); // query update() model event chalay na

        return response()->json([
            'status' => true,
            'message' => 'Order saved',
            'data' => TeamMemberResource::collection(TeamMember::ofType($type)->ordered()->with('department')->get()),
        ]);
    }

    private function fail(string $message, int $status = 422): JsonResponse
    {
        return response()->json(['status' => false, 'message' => $message], $status);
    }
}
