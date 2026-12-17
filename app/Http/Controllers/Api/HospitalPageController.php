<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\HospitalResource;
use App\Models\Hospital;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/**
 * WEBSITE (public, login lage na)
 * GET /api/hospitals          -> on thaka shob hospital + desh er list (koyta kore)
 * GET /api/hospitals/{slug}   -> ekta hospital (details page) + others (compare er 3 ta)
 */
class HospitalPageController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $data = Cache::rememberForever(Hospital::CACHE_KEY, function () use ($request) {
            $items = Hospital::active()->ordered()->get();

            $countries = [];
            foreach (Hospital::COUNTRIES as $slug => $name) {
                $count = $items->where('country', $slug)->count();
                if ($count > 0) {
                    $countries[] = ['slug' => $slug, 'name' => $name, 'count' => $count];
                }
            }

            $specialties = [];
            foreach ($items as $h) {
                foreach ((array) $h->specialties as $s) {
                    if (! in_array($s, $specialties, true)) {
                        $specialties[] = $s;
                    }
                }
            }

            return [
                'items' => $items->map(function (Hospital $h) use ($request) {
                    return (new HospitalResource($h))->forWebsite()->resolve($request);
                })->values()->all(),
                'countries' => $countries,
                'specialties' => $specialties,
            ];
        });

        return response()
            ->json(['status' => true, 'data' => $data])
            ->header('Cache-Control', 'no-cache, must-revalidate');
    }

    public function show(Request $request, string $slug): JsonResponse
    {
        $hospital = Hospital::active()->where('slug', $slug)->first();
        if (! $hospital) {
            return response()->json(['status' => false, 'message' => 'Hospital not found'], 404);
        }

        // "Compare" ongsho: ek-i desher age, tarpor onno desh (max 3)
        $sameCountry = Hospital::active()->where('country', $hospital->country)->where('id', '!=', $hospital->id)->ordered()->limit(3)->get();
        $others = $sameCountry;
        if ($others->count() < 3) {
            $others = $others->concat(
                Hospital::active()->where('country', '!=', $hospital->country)->ordered()->limit(3 - $others->count())->get()
            );
        }

        return response()->json([
            'status' => true,
            'data' => (new HospitalResource($hospital))->forWebsite(true)->resolve($request),
            'others' => $others->map(function (Hospital $h) use ($request) {
                return (new HospitalResource($h))->forWebsite()->resolve($request);
            })->values()->all(),
            'same_country' => $sameCountry->count() > 0,
        ]);
    }
}
