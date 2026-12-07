<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateBannerSettingsRequest;
use App\Http\Resources\BannerSettingResource;
use App\Http\Resources\BannerSlideResource;
use App\Models\BannerSetting;
use App\Models\BannerSlide;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

/**
 * ADMIN > HOME > BANNER (lekha)
 * GET /api/admin/banner            -> lekha + shob slide (inactive o)
 * PUT /api/admin/banner/settings   -> lekha save
 */
class BannerController extends Controller
{
    public function show(): JsonResponse
    {
        return response()->json([
            'status' => true,
            'data' => [
                'settings' => new BannerSettingResource(BannerSetting::current()),
                'slides' => BannerSlideResource::collection(BannerSlide::ordered()->get()),
                'limits' => [
                    'max_slides' => BannerSlide::MAX_SLIDES,
                    'max_image_kb' => 4096,
                    'min_image_width' => 1200,
                    'min_image_height' => 500,
                ],
            ],
        ]);
    }

    public function updateSettings(UpdateBannerSettingsRequest $request): JsonResponse
    {
        $data = $request->validated();

        $setting = DB::transaction(function () use ($data, $request) {
            $setting = BannerSetting::query()->lockForUpdate()->first() ?? new BannerSetting();

            $setting->fill([
                'tag_text' => $data['tag_text'] ?? null,
                'title' => $data['title'],
                'typed_words' => array_values($data['typed_words']),
                'description' => $data['description'] ?? null,
                'trust_points' => array_values($data['trust_points'] ?? []),
                'buttons' => array_values($data['buttons'] ?? []),
                'stats' => array_values($data['stats'] ?? []),
                'slide_interval' => (int) $data['slide_interval'],
                'address' => $data['address'] ?? null,
                'map_link' => $data['map_link'] ?? null,
                'email' => $data['email'] ?? null,
                'phones' => array_values($data['phones'] ?? []),
                'updated_by' => $request->user()->id,
            ])->save();

            return $setting;
        });

        return response()->json([
            'status' => true,
            'message' => 'Banner text saved successfully',
            'data' => new BannerSettingResource($setting),
        ]);
    }
}
