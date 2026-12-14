<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateTeleSettingsRequest;
use App\Http\Resources\TeleItemResource;
use App\Http\Resources\TeleSettingResource;
use App\Models\TeleHighlight;
use App\Models\TeleNotice;
use App\Models\TeleSetting;
use App\Models\TeleStep;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

/**
 * ADMIN > MEDICAL SERVICES > TELE CONSULTATION
 * GET /api/admin/tele-consultation            -> lekha + shob highlight/step/notice (off gula o) + icons + limits
 * PUT /api/admin/tele-consultation/settings   -> page er lekha + 2 ta chobi (multipart)
 */
class TeleController extends Controller
{
    public function index(): JsonResponse
    {
        $images = [];
        foreach (TeleSetting::IMAGES as $key => $size) {
            $images[$key] = ['min_width' => $size[0], 'min_height' => $size[1]];
        }
        $images['step'] = ['min_width' => TeleStep::IMAGE_MIN[0], 'min_height' => TeleStep::IMAGE_MIN[1]];

        return response()->json([
            'status' => true,
            'data' => [
                'settings' => new TeleSettingResource(TeleSetting::current()),
                'highlights' => TeleItemResource::collection(TeleHighlight::ordered()->get()),
                'steps' => TeleItemResource::collection(TeleStep::ordered()->get()),
                'notices' => TeleItemResource::collection(TeleNotice::ordered()->get()),
                'icons' => TeleSetting::ICONS,
                'limits' => [
                    'max_highlights' => TeleHighlight::MAX_ITEMS,
                    'max_steps' => TeleStep::MAX_ITEMS,
                    'max_notices' => TeleNotice::MAX_ITEMS,
                    'max_hero_points' => TeleSetting::MAX_HERO_POINTS,
                    'image_max_kb' => TeleSetting::IMAGE_MAX_KB,
                    'images' => $images,
                ],
            ],
        ]);
    }

    public function updateSettings(UpdateTeleSettingsRequest $request): JsonResponse
    {
        $data = $request->validated();

        // Notun chobi age save kori (DB fail korle muche dei)
        $newFiles = [];
        foreach (array_keys(TeleSetting::IMAGES) as $key) {
            if ($request->hasFile($key)) {
                $newFiles[$key] = $request->file($key)->store(TeleSetting::DIR, TeleSetting::DISK);
            }
        }

        try {
            [$setting, $oldFiles] = DB::transaction(function () use ($data, $request, $newFiles) {
                $setting = TeleSetting::query()->lockForUpdate()->first()
                    ?? new TeleSetting(TeleSetting::defaults());
                $oldFiles = [];

                $values = [];
                foreach (TeleSetting::FIELDS as $key) {
                    if (array_key_exists($key, $data)) {
                        $v = $data[$key];
                        $values[$key] = $v === '' ? null : $v;
                    }
                }
                foreach (TeleSetting::LIST_FIELDS as $key) {
                    if (array_key_exists($key, $data)) {
                        $values[$key] = array_values($data[$key]);
                    }
                }

                foreach (array_keys(TeleSetting::IMAGES) as $key) {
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
                TeleSetting::deleteFile($path);
            }
            throw $e;
        }

        // Save hoye gele purono chobi muche dei
        foreach ($oldFiles as $path) {
            if ($path && $path !== $setting->hero_image && $path !== $setting->cta_image) {
                TeleSetting::deleteFile($path);
            }
        }

        return response()->json([
            'status' => true,
            'message' => 'Tele Consultation page saved successfully',
            'data' => new TeleSettingResource($setting->fresh()),
        ]);
    }
}
