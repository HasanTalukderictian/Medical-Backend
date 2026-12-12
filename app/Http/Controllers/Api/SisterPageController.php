<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SisterConcernResource;
use App\Http\Resources\SisterJourneyStepResource;
use App\Http\Resources\SisterSettingResource;
use App\Http\Resources\SisterStatResource;
use App\Http\Resources\SisterValueResource;
use App\Models\SisterConcern;
use App\Models\SisterJourneyStep;
use App\Models\SisterSetting;
use App\Models\SisterStat;
use App\Models\SisterValue;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/**
 * WEBSITE (public, login lage na)
 * GET /api/sister-concerns -> lekha + company + number + journey + value (shudhu active, order onujayi)
 */
class SisterPageController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $data = Cache::rememberForever(SisterSetting::CACHE_KEY, function () use ($request) {
            return [
                'settings' => (new SisterSettingResource(SisterSetting::current()))->resolve($request),
                'concerns' => SisterConcernResource::collection(SisterConcern::active()->ordered()->get())->resolve($request),
                'stats' => SisterStatResource::collection(SisterStat::active()->ordered()->get())->resolve($request),
                'journey' => SisterJourneyStepResource::collection(SisterJourneyStep::active()->ordered()->get())->resolve($request),
                'values' => SisterValueResource::collection(SisterValue::active()->ordered()->get())->resolve($request),
            ];
        });

        return response()
            ->json(['status' => true, 'data' => $data])
            ->header('Cache-Control', 'no-cache, must-revalidate');
    }
}
