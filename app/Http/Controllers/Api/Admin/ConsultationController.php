<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateConsultationSettingsRequest;
use App\Http\Resources\ConsultationItemResource;
use App\Http\Resources\ConsultationSettingResource;
use App\Models\ConsultationFaq;
use App\Models\ConsultationHighlight;
use App\Models\ConsultationOffer;
use App\Models\ConsultationRequest;
use App\Models\ConsultationSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

/**
 * ADMIN > MEDICAL SERVICES > MEDICAL CONSULTATION
 * GET /api/admin/medical-consultation            -> lekha + shob highlight/offer/faq (off gula o) + icons + limits
 * PUT /api/admin/medical-consultation/settings   -> page er lekha + 2 ta chobi (multipart)
 */
class ConsultationController extends Controller
{
    public function index(): JsonResponse
    {
        $images = [];
        foreach (ConsultationSetting::IMAGES as $key => $size) {
            $images[$key] = ['min_width' => $size[0], 'min_height' => $size[1]];
        }

        return response()->json([
            'status' => true,
            'data' => [
                'settings' => new ConsultationSettingResource(ConsultationSetting::current()),
                'highlights' => ConsultationItemResource::collection(ConsultationHighlight::ordered()->get()),
                'offers' => ConsultationItemResource::collection(ConsultationOffer::ordered()->get()),
                'faqs' => ConsultationItemResource::collection(ConsultationFaq::ordered()->get()),
                'icons' => ConsultationSetting::ICONS,
                'new_requests' => ConsultationRequest::where('status', 'new')->count(),
                'limits' => [
                    'max_highlights' => ConsultationHighlight::MAX_ITEMS,
                    'max_offers' => ConsultationOffer::MAX_ITEMS,
                    'max_faqs' => ConsultationFaq::MAX_ITEMS,
                    'max_trust_points' => ConsultationSetting::MAX_TRUST_POINTS,
                    'max_specialties' => ConsultationSetting::MAX_SPECIALTIES,
                    'max_steps' => ConsultationSetting::MAX_STEPS,
                    'max_why_points' => ConsultationSetting::MAX_WHY_POINTS,
                    'image_max_kb' => ConsultationSetting::IMAGE_MAX_KB,
                    'images' => $images,
                ],
            ],
        ]);
    }

    public function updateSettings(UpdateConsultationSettingsRequest $request): JsonResponse
    {
        $data = $request->validated();

        // Notun chobi age save kori (DB fail korle muche dei)
        $newFiles = [];
        foreach (array_keys(ConsultationSetting::IMAGES) as $key) {
            if ($request->hasFile($key)) {
                $newFiles[$key] = $request->file($key)->store(ConsultationSetting::DIR, ConsultationSetting::DISK);
            }
        }

        try {
            [$setting, $oldFiles] = DB::transaction(function () use ($data, $request, $newFiles) {
                $setting = ConsultationSetting::query()->lockForUpdate()->first()
                    ?? new ConsultationSetting(ConsultationSetting::defaults());
                $oldFiles = [];

                $values = [];
                foreach (ConsultationSetting::FIELDS as $key) {
                    if (array_key_exists($key, $data)) {
                        $v = $data[$key];
                        $values[$key] = $v === '' ? null : $v;
                    }
                }
                foreach (ConsultationSetting::LIST_FIELDS as $key) {
                    if (array_key_exists($key, $data)) {
                        $values[$key] = array_values($data[$key]);
                    }
                }

                foreach (array_keys(ConsultationSetting::IMAGES) as $key) {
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
                ConsultationSetting::deleteFile($path);
            }
            throw $e;
        }

        // Save hoye gele purono chobi muche dei
        foreach ($oldFiles as $path) {
            if ($path && $path !== $setting->why_image && $path !== $setting->why_inset_image) {
                ConsultationSetting::deleteFile($path);
            }
        }

        return response()->json([
            'status' => true,
            'message' => 'Medical Consultation page saved successfully',
            'data' => new ConsultationSettingResource($setting->fresh()),
        ]);
    }
}
