<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePickDropBookingRequest;
use App\Models\PickDropBooking;
use Illuminate\Http\JsonResponse;

/**
 * WEBSITE > PICK & DROP
 * POST /api/pick-drop/bookings   "Book your ride" form (login lage na)
 */
class PickDropBookingController extends Controller
{
    public function store(StorePickDropBookingRequest $request): JsonResponse
    {
        // Bot lukano field puron korle: save kori na, kintu bot ke "success" i dekhai
        if (trim((string) $request->input('pd_trap', '')) !== '') {
            return response()->json(['status' => true, 'message' => 'Request received'], 201);
        }

        $data = $request->validated();

        // Form e flight, time, place nai. Na ashle faka / null
        $flight = isset($data['flight']) && $data['flight'] !== '' ? $data['flight'] : null;
        $time = isset($data['time']) && $data['time'] !== '' ? $data['time'] : '';   // column NULL nay, tai faka text
        $place = isset($data['place']) && $data['place'] !== '' ? $data['place'] : null;

        $item = PickDropBooking::create([
            'trip' => $data['trip'],
            'name' => $data['name'],
            'phone' => $data['phone'],
            'city' => $data['city'],
            'flight' => $flight,
            'travel_date' => $data['date'],
            'travel_time' => $time,
            'place' => $place,
            'passengers' => (int) $data['passengers'],
            'vehicle' => $data['vehicle'],
            'wheelchair' => $request->boolean('wheelchair'),
            'status' => 'new',
            'ip' => $request->ip(),
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Request received',
            'data' => ['id' => $item->id, 'ref_code' => $item->ref_code],
        ], 201);
    }
}
