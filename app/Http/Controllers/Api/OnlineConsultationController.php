<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\OnlineConsultationResource;
use App\Models\OnlineConsultation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/**
 * WEBSITE (public, login lage na)
 * GET /api/online-consultation  -> section er lekha + chobi
 * Admin section ta off korle data = null (website section lukiye fele).
 * Server cache e thake, admin kichu bodlale cache nije thekei muche jay.
 * Browser ke bola hoy prottek bar notun data niye ashte (no-cache).
 */
class OnlineConsultationController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        $data = Cache::rememberForever(OnlineConsultation::CACHE_KEY, function () use ($request) {
            $section = OnlineConsultation::current();

            return $section->is_active
                ? (new OnlineConsultationResource($section))->resolve($request)
                : null;
        });

        return response()
            ->json(['status' => true, 'data' => $data])
            ->header('Cache-Control', 'no-cache, must-revalidate');
    }
}
