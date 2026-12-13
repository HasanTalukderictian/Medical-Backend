<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAccommodationBookingRequest;
use App\Http\Resources\AccommodationItemResource;
use App\Http\Resources\AccommodationSettingResource;
use App\Models\AccommodationBooking;
use App\Models\AccommodationFaq;
use App\Models\AccommodationFeature;
use App\Models\AccommodationSetting;
use App\Models\AccommodationStay;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/**
 * WEBSITE (public, login lage na)
 * GET  /api/medical-accommodation            -> lekha + stay + feature + faq (shudhu "show" kora gula)
 * POST /api/medical-accommodation/requests   -> form er request save (minute e 5 bar)
 */
class AccommodationPageController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $data = Cache::rememberForever(AccommodationSetting::CACHE_KEY, function () use ($request) {
            return [
                'settings' => (new AccommodationSettingResource(AccommodationSetting::current()))->resolve($request),
                'stays' => AccommodationItemResource::collection(AccommodationStay::active()->ordered()->get())->resolve($request),
                'features' => AccommodationItemResource::collection(AccommodationFeature::active()->ordered()->get())->resolve($request),
                'faqs' => AccommodationItemResource::collection(AccommodationFaq::active()->ordered()->get())->resolve($request),
            ];
        });

        return response()
            ->json(['status' => true, 'data' => $data])
            ->header('Cache-Control', 'no-cache, must-revalidate');
    }

    public function storeBooking(StoreAccommodationBookingRequest $request): JsonResponse
    {
        $ok = [
            'status' => true,
            'message' => 'Request received. Our team will contact you soon.',
        ];

        // Lukano "company" field puron kora = bot. Save kori na, kintu bujhte dei na.
        if (filled($request->input('company'))) {
            return response()->json($ok, 201);
        }

        $data = $request->validated();
        $booking = AccommodationBooking::create([
            'name' => $data['name'],
            'phone' => $data['phone'],
            'city' => $data['city'],
            'stay_type' => isset($data['stay_type']) && $data['stay_type'] !== '' ? $data['stay_type'] : null,
            'check_in' => $data['check_in'],
            'check_out' => $data['check_out'],
            'guests' => isset($data['guests']) ? (int) $data['guests'] : 1,
            'notes' => isset($data['notes']) && $data['notes'] !== '' ? $data['notes'] : null,
            'status' => 'new',
            'ip' => $request->ip(),
        ]);

        $ok['data'] = ['id' => $booking->id];

        return response()->json($ok, 201);
    }
}
