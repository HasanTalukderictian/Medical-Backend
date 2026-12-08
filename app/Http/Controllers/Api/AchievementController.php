<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AchievementResource;
use App\Http\Resources\AchievementSettingResource;
use App\Models\Achievement;
use App\Models\AchievementSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/**
 * WEBSITE (public, login lage na)
 * GET /api/achievements  -> heading + shudhu active card (order onujayi)
 * Server cache e thake, admin kichu bodlale cache nije thekei muche jay.
 * Browser ke bola hoy prottek bar notun data niye ashte (no-cache).
 */
class AchievementController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $data = Cache::rememberForever(AchievementSetting::CACHE_KEY, function () use ($request) {
            return [
                'settings' => (new AchievementSettingResource(AchievementSetting::current()))->resolve($request),
                'achievements' => AchievementResource::collection(
                    Achievement::active()->ordered()->get()
                )->resolve($request),
            ];
        });

        return response()
            ->json(['status' => true, 'data' => $data])
            ->header('Cache-Control', 'no-cache, must-revalidate');
    }
}
