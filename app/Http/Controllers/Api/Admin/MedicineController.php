<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateMedicineSettingsRequest;
use App\Http\Resources\MedicineItemResource;
use App\Http\Resources\MedicineSettingResource;
use App\Models\MedicineCategory;
use App\Models\MedicinePillar;
use App\Models\MedicineRequest;
use App\Models\MedicineSetting;
use App\Models\MedicineStep;
use Illuminate\Http\JsonResponse;

/**
 * ADMIN > MEDICAL SERVICES > MEDICINE
 * GET /api/admin/medicine            -> lekha + shob pillar/step/category (off gula o) + notun request koyta + limits
 * PUT /api/admin/medicine/settings   -> page er lekha
 */
class MedicineController extends Controller
{
    public function index(): JsonResponse
    {
        $lists = [];
        foreach (MedicineSetting::LISTS as $key => $limit) {
            $lists[$key] = ['max' => $limit[0], 'length' => $limit[1]];
        }

        return response()->json([
            'status' => true,
            'data' => [
                'settings' => new MedicineSettingResource(MedicineSetting::current()),
                'pillars' => MedicineItemResource::collection(MedicinePillar::ordered()->get()),
                'steps' => MedicineItemResource::collection(MedicineStep::ordered()->get()),
                'categories' => MedicineItemResource::collection(MedicineCategory::ordered()->get()),
                'new_requests' => MedicineRequest::where('status', 'new')->count(),
                'icons' => MedicineSetting::ICONS,
                'limits' => [
                    'lists' => $lists,
                    'pillars' => ['max' => MedicinePillar::MAX_ITEMS, 'title' => MedicinePillar::TITLE_MAX, 'text' => MedicinePillar::TEXT_MAX],
                    'steps' => ['max' => MedicineStep::MAX_ITEMS, 'title' => MedicineStep::TITLE_MAX, 'text' => MedicineStep::TEXT_MAX],
                    'categories' => ['max' => MedicineCategory::MAX_ITEMS, 'title' => MedicineCategory::TITLE_MAX, 'text' => MedicineCategory::TEXT_MAX],
                ],
            ],
        ]);
    }

    public function updateSettings(UpdateMedicineSettingsRequest $request): JsonResponse
    {
        $data = $request->validated();
        $setting = MedicineSetting::current();

        $values = [];
        foreach (MedicineSetting::FIELDS as $key) {
            if (array_key_exists($key, $data)) {
                $values[$key] = $data[$key] === '' ? null : $data[$key];
            }
        }
        foreach (array_keys(MedicineSetting::LISTS) as $key) {
            if (array_key_exists($key, $data)) {
                $values[$key] = array_values($data[$key]);
            }
        }
        if (array_key_exists('track_show', $data)) {
            $values['track_show'] = $request->boolean('track_show');
        }
        if (array_key_exists('track_done', $data)) {
            $values['track_done'] = (int) $data['track_done'];
        }
        $values['updated_by'] = $request->user()->id;

        $setting->fill($values)->save();

        return response()->json([
            'status' => true,
            'message' => 'Medicine page saved successfully',
            'data' => new MedicineSettingResource($setting->fresh()),
        ]);
    }
}
