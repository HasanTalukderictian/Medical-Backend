<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAirTicketRequestRequest;
use App\Http\Resources\AirTicketItemResource;
use App\Http\Resources\AirTicketSettingResource;
use App\Models\AirTicketRequest;
use App\Models\AirTicketRoute;
use App\Models\AirTicketSetting;
use App\Models\AirTicketStep;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/**
 * WEBSITE (public, login lage na)
 * GET  /api/air-ticket           -> page er lekha + city list + on thaka route, step (order onujayi)
 * POST /api/air-ticket/requests  -> "Request your flight" form (minute e 5 bar)
 */
class AirTicketPageController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $data = Cache::rememberForever(AirTicketSetting::CACHE_KEY, function () use ($request) {
            $list = function ($model) use ($request) {
                $items = AirTicketItemResource::collection($model::active()->ordered()->get())->resolve($request);

                // website e is_active / sort_order lage na
                return array_map(function ($x) {
                    unset($x['is_active'], $x['sort_order']);

                    return $x;
                }, $items);
            };

            $settings = (new AirTicketSettingResource(AirTicketSetting::current()))->resolve($request);
            unset($settings['updated_at']);

            return [
                'settings' => $settings,
                'routes' => $list(AirTicketRoute::class),
                'steps' => $list(AirTicketStep::class),
            ];
        });

        return response()
            ->json(['status' => true, 'data' => $data])
            ->header('Cache-Control', 'no-cache, must-revalidate');
    }

    public function store(StoreAirTicketRequestRequest $request): JsonResponse
    {
        // Bot lukano field puron korle: save kori na, kintu bot ke "success" i dekhai
        if (trim((string) $request->input('at_trap', '')) !== '') {
            return response()->json(['status' => true, 'message' => 'Request received'], 201);
        }

        $data = $request->validated();
        $item = AirTicketRequest::create([
            'trip' => $data['trip'],
            'from_city' => $data['from_city'],
            'to_city' => $data['to_city'],
            'depart_date' => $data['depart_date'],
            'return_date' => $data['trip'] === 'round' ? ($data['return_date'] ?? null) : null,
            'travelers' => (int) $data['travelers'],
            'assist' => $request->boolean('assist'),
            'name' => $data['name'],
            'phone' => $data['phone'],
            'status' => 'new',
            'ip' => $request->ip(),
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Request received',
            'data' => ['id' => $item->id],
        ], 201);
    }
}
