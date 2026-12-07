<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BannerSettingResource;
use App\Http\Resources\BannerSlideResource;
use App\Models\BannerSetting;
use App\Models\BannerSlide;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/**
 * WEBSITE (public, login lage na)
 * GET /api/banner  -> lekha + shudhu active slide
 * Cache e thake, admin kichu bodlale cache nije thekei muche jay.
 */
class BannerController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        $data = Cache::rememberForever(BannerSetting::CACHE_KEY, function () use ($request) {
            return [
                'settings' => (new BannerSettingResource(BannerSetting::current()))->resolve($request),
                'slides' => BannerSlideResource::collection(
                    BannerSlide::active()->ordered()->get()
                )->resolve($request),
            ];
        });

        return response()
            ->json(['status' => true, 'data' => $data])
            ->header('Cache-Control', 'public, max-age=60');
    }
}
