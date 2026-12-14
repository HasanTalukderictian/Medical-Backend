<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAirRequestRequest;
use App\Http\Resources\AirItemResource;
use App\Http\Resources\AirSettingResource;
use App\Models\AirAmbulanceBenefit;
use App\Models\AirAmbulanceRequest;
use App\Models\AirAmbulanceService;
use App\Models\AirAmbulanceSetting;
use App\Models\AirAmbulanceStep;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/**
 * WEBSITE (public, login lage na)
 * GET  /api/air-ambulance            -> lekha + service + benefit + step (shudhu "show" kora gula)
 * POST /api/air-ambulance/requests   -> request form save (minute e 5 bar)
 */
class AirAmbulancePageController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $data = Cache::rememberForever(AirAmbulanceSetting::CACHE_KEY, function () use ($request) {
            return [
                'settings' => (new AirSettingResource(AirAmbulanceSetting::current()))->resolve($request),
                'services' => AirItemResource::collection(AirAmbulanceService::active()->ordered()->get())->resolve($request),
                'benefits' => AirItemResource::collection(AirAmbulanceBenefit::active()->ordered()->get())->resolve($request),
                'steps' => AirItemResource::collection(AirAmbulanceStep::active()->ordered()->get())->resolve($request),
            ];
        });

        return response()
            ->json(['status' => true, 'data' => $data])
            ->header('Cache-Control', 'no-cache, must-revalidate');
    }

    public function storeRequest(StoreAirRequestRequest $request): JsonResponse
    {
        $message = 'Request received. Our team will call you very soon.';

        // Lukano "aa_trap" field puron kora = bot. Save kori na, kintu bujhte dei na.
        if (filled($request->input('aa_trap'))) {
            return response()->json([
                'status' => true,
                'message' => $message,
                'data' => ['ref_code' => AirAmbulanceRequest::newRefCode()],
            ], 201);
        }

        $data = $request->validated();
        $service = ! empty($data['service_id']) ? AirAmbulanceService::find($data['service_id']) : null;

        $item = AirAmbulanceRequest::create([
            'ref_code' => AirAmbulanceRequest::newRefCode(),
            'name' => $data['name'],
            'phone' => $data['phone'],
            'from_location' => $data['from_location'],
            'to_location' => $data['to_location'],
            'service_id' => $service ? $service->id : null,
            'service' => $service ? $service->title : null,
            'urgency' => $data['urgency'],
            'notes' => ($data['notes'] ?? '') !== '' ? $data['notes'] : null,
            'status' => 'new',
            'ip' => $request->ip(),
        ]);

        return response()->json([
            'status' => true,
            'message' => $message,
            'data' => ['ref_code' => $item->ref_code],
        ], 201);
    }
}
