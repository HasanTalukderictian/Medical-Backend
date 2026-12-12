<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AboutPointResource;
use App\Http\Resources\AboutReasonResource;
use App\Http\Resources\AboutSettingResource;
use App\Http\Resources\AboutStatResource;
use App\Models\AboutPoint;
use App\Models\AboutReason;
use App\Models\AboutSetting;
use App\Models\AboutStat;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/**
 * WEBSITE (public, login lage na)
 * GET /api/about  -> lekha + chobi + stats + story points + reasons (shudhu active, order onujayi)
 */
class AboutController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $data = Cache::rememberForever(AboutSetting::CACHE_KEY, function () use ($request) {
            return [
                'settings' => (new AboutSettingResource(AboutSetting::current()))->resolve($request),
                'stats' => AboutStatResource::collection(AboutStat::active()->ordered()->get())->resolve($request),
                'points' => AboutPointResource::collection(AboutPoint::active()->ordered()->get())->resolve($request),
                'reasons' => AboutReasonResource::collection(AboutReason::active()->ordered()->get())->resolve($request),
            ];
        });

        return response()
            ->json(['status' => true, 'data' => $data])
            ->header('Cache-Control', 'no-cache, must-revalidate');
    }
}
