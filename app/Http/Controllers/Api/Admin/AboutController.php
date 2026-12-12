<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateAboutSettingsRequest;
use App\Http\Resources\AboutPointResource;
use App\Http\Resources\AboutReasonResource;
use App\Http\Resources\AboutSettingResource;
use App\Http\Resources\AboutStatResource;
use App\Models\AboutPoint;
use App\Models\AboutReason;
use App\Models\AboutSetting;
use App\Models\AboutStat;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Throwable;

/**
 * ADMIN > COMPANY > ABOUT US
 * GET /api/admin/about            -> lekha + chobi + shob stat/point/reason (off gula o) + icons + limits
 * PUT /api/admin/about/settings   -> lekha + hero/story chobi save (chobi thakle POST + _method=PUT)
 */
class AboutController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'status' => true,
            'data' => [
                'settings' => new AboutSettingResource(AboutSetting::current()),
                'stats' => AboutStatResource::collection(AboutStat::ordered()->get()),
                'points' => AboutPointResource::collection(AboutPoint::ordered()->get()),
                'reasons' => AboutReasonResource::collection(AboutReason::ordered()->get()),
                'icons' => AboutReason::ICONS,
                'limits' => [
                    'max_stats' => AboutStat::MAX_ITEMS,
                    'max_points' => AboutPoint::MAX_ITEMS,
                    'max_reasons' => AboutReason::MAX_ITEMS,
                    'max_stat_value' => AboutStat::MAX_VALUE,
                    'max_image_kb' => AboutSetting::MAX_IMAGE_KB,
                    'min_image_size' => AboutSetting::MIN_IMAGE_SIZE,
                ],
            ],
        ]);
    }

    public function updateSettings(UpdateAboutSettingsRequest $request): JsonResponse
    {
        $data = $request->validated();

        // Notun chobi age store kori (fail hole pore muche feli)
        $newPaths = [];
        foreach (AboutSetting::IMAGES as $field => $column) {
            if ($request->hasFile($field)) {
                $newPaths[$column] = $request->file($field)->store(AboutSetting::DIR, AboutSetting::DISK);
            }
        }

        $oldPaths = [];

        try {
            $setting = DB::transaction(function () use ($data, $request, $newPaths, &$oldPaths) {
                $setting = AboutSetting::query()->lockForUpdate()->first() ?? new AboutSetting(AboutSetting::defaults());

                $values = [];
                foreach (AboutSetting::FIELDS as $key) {
                    if (array_key_exists($key, $data)) {
                        $v = $data[$key];
                        $values[$key] = $v === '' ? null : $v;
                    }
                }

                foreach (AboutSetting::IMAGES as $field => $column) {
                    if (isset($newPaths[$column])) {
                        $oldPaths[] = $setting->{$column};
                        $values[$column] = $newPaths[$column];
                    } elseif ($request->boolean('remove_'.$field)) {
                        $oldPaths[] = $setting->{$column};
                        $values[$column] = null;
                    }
                }

                $values['updated_by'] = $request->user()->id;
                $setting->fill($values)->save();

                return $setting;
            });
        } catch (Throwable $e) {
            foreach ($newPaths as $path) {
                AboutSetting::deleteFile($path);
            }
            throw $e;
        }

        // Save hoye gele purono chobi muche dei
        foreach ($oldPaths as $path) {
            if ($path && ! in_array($path, $newPaths, true)) {
                AboutSetting::deleteFile($path);
            }
        }

        return response()->json([
            'status' => true,
            'message' => 'About page saved successfully',
            'data' => new AboutSettingResource($setting->fresh()),
        ]);
    }
}
