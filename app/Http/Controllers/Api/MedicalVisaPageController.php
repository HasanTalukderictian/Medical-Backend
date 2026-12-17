<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\MedicalVisaItemResource;
use App\Http\Resources\MedicalVisaSettingResource;
use App\Models\MedicalVisaSetting;
use App\Models\VisaCountry;
use App\Models\VisaService;
use App\Models\VisaStep;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/**
 * WEBSITE (public, login lage na)
 * GET /api/medical-visa  -> page er lekha + on thaka country, card, step (order onujayi)
 */
class MedicalVisaPageController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $data = Cache::rememberForever(MedicalVisaSetting::CACHE_KEY, function () use ($request) {
            $list = function ($model) use ($request) {
                $items = MedicalVisaItemResource::collection($model::active()->ordered()->get())->resolve($request);

                // website e is_active / sort_order lage na
                return array_map(function ($x) {
                    unset($x['is_active'], $x['sort_order']);

                    return $x;
                }, $items);
            };

            return [
                'settings' => (new MedicalVisaSettingResource(MedicalVisaSetting::current()))->resolve($request),
                'countries' => $list(VisaCountry::class),
                'services' => $list(VisaService::class),
                'steps' => $list(VisaStep::class),
            ];
        });

        return response()
            ->json(['status' => true, 'data' => $data])
            ->header('Cache-Control', 'no-cache, must-revalidate');
    }
}
