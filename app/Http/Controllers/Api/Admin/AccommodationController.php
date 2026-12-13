<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateAccommodationSettingsRequest;
use App\Http\Resources\AccommodationItemResource;
use App\Http\Resources\AccommodationSettingResource;
use App\Models\AccommodationBooking;
use App\Models\AccommodationFaq;
use App\Models\AccommodationFeature;
use App\Models\AccommodationSetting;
use App\Models\AccommodationStay;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

/**
 * ADMIN > MEDICAL SERVICES > MEDICAL ACCOMMODATION
 * GET /api/admin/medical-accommodation            -> lekha + shob stay/feature/faq (off gula o) + icons + limits
 * PUT /api/admin/medical-accommodation/settings   -> page er lekha + hero chobi (multipart)
 */
class AccommodationController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'status' => true,
            'data' => [
                'settings' => new AccommodationSettingResource(AccommodationSetting::current()),
                'stays' => AccommodationItemResource::collection(AccommodationStay::ordered()->get()),
                'features' => AccommodationItemResource::collection(AccommodationFeature::ordered()->get()),
                'faqs' => AccommodationItemResource::collection(AccommodationFaq::ordered()->get()),
                'icons' => AccommodationSetting::ICONS,
                'new_requests' => AccommodationBooking::where('status', 'new')->count(),
                'limits' => [
                    'max_stays' => AccommodationStay::MAX_ITEMS,
                    'max_stay_features' => AccommodationStay::MAX_FEATURES,
                    'max_features' => AccommodationFeature::MAX_ITEMS,
                    'max_faqs' => AccommodationFaq::MAX_ITEMS,
                    'max_points' => AccommodationSetting::MAX_POINTS,
                    'max_steps' => AccommodationSetting::MAX_STEPS,
                    'max_cities' => AccommodationSetting::MAX_CITIES,
                    'image_max_kb' => AccommodationSetting::IMAGE_MAX_KB,
                    'image_min_width' => AccommodationSetting::IMAGE_MIN_WIDTH,
                    'image_min_height' => AccommodationSetting::IMAGE_MIN_HEIGHT,
                ],
            ],
        ]);
    }

    public function updateSettings(UpdateAccommodationSettingsRequest $request): JsonResponse
    {
        $data = $request->validated();

        // Notun chobi age save kori (DB fail korle muche dei)
        $newImage = $request->hasFile('hero_image')
            ? $request->file('hero_image')->store(AccommodationSetting::DIR, AccommodationSetting::DISK)
            : null;

        try {
            [$setting, $oldImage] = DB::transaction(function () use ($data, $request, $newImage) {
                $setting = AccommodationSetting::query()->lockForUpdate()->first()
                    ?? new AccommodationSetting(AccommodationSetting::defaults());
                $oldImage = null;

                $values = [];
                foreach (AccommodationSetting::FIELDS as $key) {
                    if (array_key_exists($key, $data)) {
                        $v = $data[$key];
                        $values[$key] = $v === '' ? null : $v;
                    }
                }
                foreach (AccommodationSetting::LIST_FIELDS as $key) {
                    if (array_key_exists($key, $data)) {
                        $values[$key] = array_values($data[$key]);
                    }
                }

                if ($newImage) {
                    $oldImage = $setting->hero_image;
                    $values['hero_image'] = $newImage;
                } elseif ($request->boolean('remove_hero_image')) {
                    $oldImage = $setting->hero_image;
                    $values['hero_image'] = null;
                }

                $values['updated_by'] = $request->user()->id;
                $setting->fill($values)->save();

                return [$setting, $oldImage];
            });
        } catch (\Throwable $e) {
            AccommodationSetting::deleteFile($newImage);
            throw $e;
        }

        // Save hoye gele purono chobi muche dei
        if ($oldImage && $oldImage !== $setting->hero_image) {
            AccommodationSetting::deleteFile($oldImage);
        }

        return response()->json([
            'status' => true,
            'message' => 'Medical Accommodation page saved successfully',
            'data' => new AccommodationSettingResource($setting->fresh()),
        ]);
    }
}
