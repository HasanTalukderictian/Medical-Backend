<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateCareerSettingsRequest;
use App\Http\Resources\CareerJobResource;
use App\Http\Resources\CareerSettingResource;
use App\Models\CareerApplication;
use App\Models\CareerJob;
use App\Models\CareerSetting;
use Illuminate\Http\JsonResponse;

/**
 * ADMIN > CAREER
 * GET /api/admin/career            -> lekha + shob job (off gula o, application koyta shoho) + notun application + limits
 * PUT /api/admin/career/settings   -> page er lekha + common benefit + HR email
 */
class CareerController extends Controller
{
    public function index(): JsonResponse
    {
        $lists = [];
        foreach (CareerJob::LISTS as $key => $limit) {
            $lists[$key] = ['max' => $limit[0], 'length' => $limit[1]];
        }

        return response()->json([
            'status' => true,
            'data' => [
                'settings' => new CareerSettingResource(CareerSetting::current()),
                'jobs' => CareerJobResource::collection(CareerJob::withCount('applications')->ordered()->get()),
                'new_applications' => CareerApplication::where('status', 'new')->count(),
                'limits' => [
                    'jobs' => CareerJob::MAX_ITEMS,
                    'types' => CareerJob::TYPES,
                    'lists' => $lists,
                    'benefits' => ['max' => CareerSetting::BENEFITS_MAX, 'length' => CareerSetting::BENEFIT_LENGTH],
                ],
            ],
        ]);
    }

    public function updateSettings(UpdateCareerSettingsRequest $request): JsonResponse
    {
        $data = $request->validated();
        $setting = CareerSetting::current();

        $values = [];
        foreach (CareerSetting::FIELDS as $key) {
            if (array_key_exists($key, $data)) {
                $values[$key] = $data[$key] === '' ? null : $data[$key];
            }
        }
        if (array_key_exists('benefits', $data)) {
            $values['benefits'] = array_values($data['benefits']);
        }
        $values['updated_by'] = $request->user()->id;

        $setting->fill($values)->save();

        return response()->json([
            'status' => true,
            'message' => 'Career page saved successfully',
            'data' => new CareerSettingResource($setting->fresh()),
        ]);
    }
}
