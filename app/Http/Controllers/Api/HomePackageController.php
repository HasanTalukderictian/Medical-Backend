<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\HomePackageResource;
use App\Http\Resources\HomePackageSettingResource;
use App\Models\HomePackage;
use App\Models\HomePackageSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/**
 * WEBSITE (public, login lage na)
 * GET /api/home-packages  -> heading + shudhu active card (order onujayi)
 * Server cache e thake, admin kichu bodlale cache nije thekei muche jay.
 * Browser ke bola hoy prottek bar notun data niye ashte (no-cache).
 */
class HomePackageController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $data = Cache::rememberForever(HomePackageSetting::CACHE_KEY, function () use ($request) {
            return [
                'settings' => (new HomePackageSettingResource(HomePackageSetting::current()))->resolve($request),
                'packages' => HomePackageResource::collection(
                    HomePackage::active()->ordered()->get()
                )->resolve($request),
            ];
        });

        return response()
            ->json(['status' => true, 'data' => $data])
            ->header('Cache-Control', 'no-cache, must-revalidate');
    }
}
