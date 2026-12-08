<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ReorderAchievementsRequest;
use App\Http\Requests\Admin\StoreAchievementRequest;
use App\Http\Requests\Admin\UpdateAchievementRequest;
use App\Http\Requests\Admin\UpdateAchievementSettingsRequest;
use App\Http\Resources\AchievementResource;
use App\Http\Resources\AchievementSettingResource;
use App\Models\Achievement;
use App\Models\AchievementSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * ADMIN > HOME > ACHIEVEMENTS
 * GET    /api/admin/achievements                  -> heading + shob card (inactive o) + icons + limits
 * PUT    /api/admin/achievements/settings         -> heading save
 * POST   /api/admin/achievements                  -> notun card
 * PUT    /api/admin/achievements/{achievement}    -> card bodlano
 * DELETE /api/admin/achievements/{achievement}    -> card muche
 * POST   /api/admin/achievements/reorder          -> order bodlano (ids[])
 */
class AchievementController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'status' => true,
            'data' => [
                'settings' => new AchievementSettingResource(AchievementSetting::current()),
                'achievements' => AchievementResource::collection(Achievement::ordered()->get()),
                'icons' => Achievement::ICONS,
                'limits' => [
                    'max_achievements' => Achievement::MAX_ACHIEVEMENTS,
                    'max_value' => Achievement::MAX_VALUE,
                ],
            ],
        ]);
    }

    public function updateSettings(UpdateAchievementSettingsRequest $request): JsonResponse
    {
        $data = $request->validated();

        $setting = DB::transaction(function () use ($data, $request) {
            $setting = AchievementSetting::query()->lockForUpdate()->first() ?? new AchievementSetting();

            $setting->fill([
                'eyebrow' => $data['eyebrow'] ?? null,
                'heading' => $data['heading'],
                'updated_by' => $request->user()->id,
            ])->save();

            return $setting;
        });

        return response()->json([
            'status' => true,
            'message' => 'Heading saved successfully',
            'data' => new AchievementSettingResource($setting),
        ]);
    }

    public function store(StoreAchievementRequest $request): JsonResponse
    {
        if (Achievement::count() >= Achievement::MAX_ACHIEVEMENTS) {
            return $this->fail('You can add up to '.Achievement::MAX_ACHIEVEMENTS.' cards. Delete one first.');
        }

        $item = DB::transaction(fn () => Achievement::create([
            'label' => $request->input('label'),
            'icon' => $request->input('icon'),
            'value' => (int) $request->input('value'),
            'suffix' => $request->input('suffix') ?: null,
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => (int) Achievement::max('sort_order') + 1,
            'created_by' => $request->user()->id,
            'updated_by' => $request->user()->id,
        ]));

        return response()->json([
            'status' => true,
            'message' => 'Card added successfully',
            'data' => new AchievementResource($item),
        ], 201);
    }

    public function update(UpdateAchievementRequest $request, Achievement $achievement): JsonResponse
    {
        $data = $request->safe()->only(['label', 'icon']);

        if ($request->has('value')) {
            $data['value'] = (int) $request->input('value');
        }
        if ($request->has('suffix')) {
            $data['suffix'] = $request->input('suffix') ?: null;
        }
        if ($request->has('is_active')) {
            $data['is_active'] = $request->boolean('is_active');
        }
        $data['updated_by'] = $request->user()->id;

        $achievement->update($data);

        return response()->json([
            'status' => true,
            'message' => 'Card updated successfully',
            'data' => new AchievementResource($achievement->fresh()),
        ]);
    }

    public function destroy(Achievement $achievement): JsonResponse
    {
        $achievement->delete();

        return response()->json([
            'status' => true,
            'message' => 'Card deleted successfully',
        ]);
    }

    public function reorder(ReorderAchievementsRequest $request): JsonResponse
    {
        $ids = array_map('intval', $request->input('ids'));
        $all = Achievement::pluck('id')->map(fn ($id) => (int) $id)->all();

        sort($all);
        $check = $ids;
        sort($check);
        if ($check !== $all) {
            return $this->fail('Send the id of every card to change the order.');
        }

        DB::transaction(function () use ($ids) {
            foreach ($ids as $index => $id) {
                Achievement::whereKey($id)->update(['sort_order' => $index + 1]);
            }
        });

        // update() query model event chalay na, tai nije cache muchi
        Cache::forget(AchievementSetting::CACHE_KEY);

        return response()->json([
            'status' => true,
            'message' => 'Order saved',
            'data' => AchievementResource::collection(Achievement::ordered()->get()),
        ]);
    }

    private function fail(string $message, int $status = 422): JsonResponse
    {
        return response()->json(['status' => false, 'message' => $message], $status);
    }
}
