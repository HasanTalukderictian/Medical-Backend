<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TeleItemResource;
use App\Http\Resources\TeleSettingResource;
use App\Models\TeleHighlight;
use App\Models\TeleNotice;
use App\Models\TeleSetting;
use App\Models\TeleStep;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/**
 * WEBSITE (public, login lage na)
 * GET /api/tele-consultation  -> lekha + highlight + step + notice (shudhu "show" kora gula)
 */
class TelePageController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $data = Cache::rememberForever(TeleSetting::CACHE_KEY, function () use ($request) {
            return [
                'settings' => (new TeleSettingResource(TeleSetting::current()))->resolve($request),
                'highlights' => TeleItemResource::collection(TeleHighlight::active()->ordered()->get())->resolve($request),
                'steps' => TeleItemResource::collection(TeleStep::active()->ordered()->get())->resolve($request),
                'notices' => TeleItemResource::collection(TeleNotice::active()->ordered()->get())->resolve($request),
            ];
        });

        return response()
            ->json(['status' => true, 'data' => $data])
            ->header('Cache-Control', 'no-cache, must-revalidate');
    }
}
