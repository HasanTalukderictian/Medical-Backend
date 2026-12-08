<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\OfferResource;
use App\Http\Resources\OfferSettingResource;
use App\Models\Offer;
use App\Models\OfferSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/**
 * WEBSITE (public, login lage na)
 * GET /api/offers  -> heading + shudhu active card (order onujayi)
 * Server cache e thake, admin kichu bodlale cache nije thekei muche jay.
 * Browser ke bola hoy prottek bar notun data niye ashte (no-cache).
 */
class OfferController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $data = Cache::rememberForever(OfferSetting::CACHE_KEY, function () use ($request) {
            return [
                'settings' => (new OfferSettingResource(OfferSetting::current()))->resolve($request),
                'offers' => OfferResource::collection(
                    Offer::active()->ordered()->get()
                )->resolve($request),
            ];
        });

        return response()
            ->json(['status' => true, 'data' => $data])
            ->header('Cache-Control', 'no-cache, must-revalidate');
    }
}
