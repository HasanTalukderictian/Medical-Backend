<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSisterSettingsRequest;
use App\Http\Resources\SisterConcernResource;
use App\Http\Resources\SisterJourneyStepResource;
use App\Http\Resources\SisterSettingResource;
use App\Http\Resources\SisterStatResource;
use App\Http\Resources\SisterValueResource;
use App\Models\SisterConcern;
use App\Models\SisterJourneyStep;
use App\Models\SisterSetting;
use App\Models\SisterStat;
use App\Models\SisterValue;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

/**
 * ADMIN > COMPANY > SISTER CONCERNS
 * GET /api/admin/sister-concerns            -> lekha + shob company/number/journey/value (off gula o) + icons + limits
 * PUT /api/admin/sister-concerns/settings   -> page er lekha save
 */
class SisterController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'status' => true,
            'data' => [
                'settings' => new SisterSettingResource(SisterSetting::current()),
                'concerns' => SisterConcernResource::collection(SisterConcern::ordered()->get()),
                'stats' => SisterStatResource::collection(SisterStat::ordered()->get()),
                'journey' => SisterJourneyStepResource::collection(SisterJourneyStep::ordered()->get()),
                'values' => SisterValueResource::collection(SisterValue::ordered()->get()),
                'icons' => SisterSetting::ICONS,
                'limits' => [
                    'max_concerns' => SisterConcern::MAX_ITEMS,
                    'max_services' => SisterConcern::MAX_SERVICES,
                    'max_stats' => SisterStat::MAX_ITEMS,
                    'max_journey' => SisterJourneyStep::MAX_ITEMS,
                    'max_values' => SisterValue::MAX_ITEMS,
                    'max_stat_value' => SisterStat::MAX_VALUE,
                    'logo_max_kb' => SisterConcern::LOGO_MAX_KB,
                    'logo_min_size' => SisterConcern::LOGO_MIN_SIZE,
                    'image_max_kb' => SisterConcern::IMAGE_MAX_KB,
                    'image_min_width' => SisterConcern::IMAGE_MIN_WIDTH,
                    'image_min_height' => SisterConcern::IMAGE_MIN_HEIGHT,
                ],
            ],
        ]);
    }

    public function updateSettings(UpdateSisterSettingsRequest $request): JsonResponse
    {
        $data = $request->validated();

        $setting = DB::transaction(function () use ($data, $request) {
            $setting = SisterSetting::query()->lockForUpdate()->first() ?? new SisterSetting(SisterSetting::defaults());

            $values = [];
            foreach (SisterSetting::FIELDS as $key) {
                if (array_key_exists($key, $data)) {
                    $v = $data[$key];
                    $values[$key] = $v === '' ? null : $v;
                }
            }
            $values['updated_by'] = $request->user()->id;
            $setting->fill($values)->save();

            return $setting;
        });

        return response()->json([
            'status' => true,
            'message' => 'Sister Concern page saved successfully',
            'data' => new SisterSettingResource($setting->fresh()),
        ]);
    }
}
