<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TestimonialResource;
use App\Http\Resources\TestimonialSettingResource;
use App\Models\Testimonial;
use App\Models\TestimonialSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/**
 * WEBSITE (public, login lage na)
 * GET /api/testimonials  -> bam pasher lekha + shudhu active review (order onujayi) + gor rating
 * Server cache e thake, admin kichu bodlale cache nije thekei muche jay.
 * Browser ke bola hoy prottek bar notun data niye ashte (no-cache).
 */
class TestimonialController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $data = Cache::rememberForever(TestimonialSetting::CACHE_KEY, function () use ($request) {
            $items = Testimonial::active()->ordered()->get();

            return [
                'settings' => (new TestimonialSettingResource(TestimonialSetting::current()))->resolve($request),
                'testimonials' => TestimonialResource::collection($items)->resolve($request),
                'average_rating' => $items->count() ? round($items->avg('rating'), 1) : null,
                'total' => $items->count(),
            ];
        });

        return response()
            ->json(['status' => true, 'data' => $data])
            ->header('Cache-Control', 'no-cache, must-revalidate');
    }
}
