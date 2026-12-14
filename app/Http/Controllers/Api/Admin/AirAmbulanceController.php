<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateAirSettingsRequest;
use App\Http\Resources\AirItemResource;
use App\Http\Resources\AirSettingResource;
use App\Models\AirAmbulanceBenefit;
use App\Models\AirAmbulanceRequest;
use App\Models\AirAmbulanceService;
use App\Models\AirAmbulanceSetting;
use App\Models\AirAmbulanceStep;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

/**
 * ADMIN > MEDICAL SERVICES > AIR AMBULANCE
 * GET /api/admin/air-ambulance            -> lekha + shob service/benefit/step (off gula o) + notun request koyta + limits
 * PUT /api/admin/air-ambulance/settings   -> page er lekha + hero chobi (multipart)
 */
class AirAmbulanceController extends Controller
{
    public function index(): JsonResponse
    {
        $images = [];
        foreach (AirAmbulanceSetting::IMAGES as $key => $size) {
            $images[$key] = ['min_width' => $size[0], 'min_height' => $size[1]];
        }

        return response()->json([
            'status' => true,
            'data' => [
                'settings' => new AirSettingResource(AirAmbulanceSetting::current()),
                'services' => AirItemResource::collection(AirAmbulanceService::ordered()->get()),
                'benefits' => AirItemResource::collection(AirAmbulanceBenefit::ordered()->get()),
                'steps' => AirItemResource::collection(AirAmbulanceStep::ordered()->get()),
                'new_requests' => AirAmbulanceRequest::where('status', 'new')->count(),
                'icons' => AirAmbulanceSetting::ICONS,
                'limits' => [
                    'max_services' => AirAmbulanceService::MAX_ITEMS,
                    'max_service_points' => AirAmbulanceService::MAX_FEATURES,
                    'max_benefits' => AirAmbulanceBenefit::MAX_ITEMS,
                    'max_steps' => AirAmbulanceStep::MAX_ITEMS,
                    'max_hero_points' => AirAmbulanceSetting::MAX_HERO_POINTS,
                    'max_cities' => AirAmbulanceSetting::MAX_CITIES,
                    'image_max_kb' => AirAmbulanceSetting::IMAGE_MAX_KB,
                    'images' => $images,
                ],
            ],
        ]);
    }

    public function updateSettings(UpdateAirSettingsRequest $request): JsonResponse
    {
        $data = $request->validated();

        // Notun chobi age save kori (DB fail korle muche dei)
        $newFiles = [];
        foreach (array_keys(AirAmbulanceSetting::IMAGES) as $key) {
            if ($request->hasFile($key)) {
                $newFiles[$key] = $request->file($key)->store(AirAmbulanceSetting::DIR, AirAmbulanceSetting::DISK);
            }
        }

        try {
            [$setting, $oldFiles] = DB::transaction(function () use ($data, $request, $newFiles) {
                $setting = AirAmbulanceSetting::query()->lockForUpdate()->first()
                    ?? new AirAmbulanceSetting(AirAmbulanceSetting::defaults());
                $oldFiles = [];

                $values = [];
                foreach (AirAmbulanceSetting::FIELDS as $key) {
                    if (array_key_exists($key, $data)) {
                        $v = $data[$key];
                        $values[$key] = $v === '' ? null : $v;
                    }
                }
                foreach (AirAmbulanceSetting::LIST_FIELDS as $key) {
                    if (array_key_exists($key, $data)) {
                        $values[$key] = array_values($data[$key]);
                    }
                }

                foreach (array_keys(AirAmbulanceSetting::IMAGES) as $key) {
                    if (isset($newFiles[$key])) {
                        $oldFiles[] = $setting->{$key};
                        $values[$key] = $newFiles[$key];
                    } elseif ($request->boolean('remove_'.$key)) {
                        $oldFiles[] = $setting->{$key};
                        $values[$key] = null;
                    }
                }

                $values['updated_by'] = $request->user()->id;
                $setting->fill($values)->save();

                return [$setting, $oldFiles];
            });
        } catch (\Throwable $e) {
            foreach ($newFiles as $path) {
                AirAmbulanceSetting::deleteFile($path);
            }
            throw $e;
        }

        // Save hoye gele purono chobi muche dei
        foreach ($oldFiles as $path) {
            if ($path && $path !== $setting->hero_image) {
                AirAmbulanceSetting::deleteFile($path);
            }
        }

        return response()->json([
            'status' => true,
            'message' => 'Air Ambulance page saved successfully',
            'data' => new AirSettingResource($setting->fresh()),
        ]);
    }
}
