<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLocalGuideBookingRequest;
use App\Models\LocalGuideBooking;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LocalGuideBookingController extends Controller
{
    /* ---------- PUBLIC: website booking form submit ---------- */
    public function store(StoreLocalGuideBookingRequest $request)
    {
        $data = $request->validated();
        $data['ref'] = 'LG-' . strtoupper(Str::random(6));
        $data['status'] = 'new';
        $data['female'] = (bool) ($data['female'] ?? false);

        $booking = LocalGuideBooking::create($data);

        return response()->json([
            'message' => 'Booking request received.',
            'ref'     => $booking->ref,
            'data'    => $booking,
        ], 201);
    }

    /* ---------- ADMIN ---------- */
    public function index(Request $request)
    {
        $q = LocalGuideBooking::query()->latest();

        if ($status = $request->query('status')) {
            $q->where('status', $status);
        }
        if ($search = trim((string) $request->query('search'))) {
            $q->where(function ($w) use ($search) {
                $w->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('ref', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhere('guide', 'like', "%{$search}%");
            });
        }

        return response()->json($q->paginate(15));
    }

    public function show(LocalGuideBooking $localGuideBooking)
    {
        return response()->json(['data' => $localGuideBooking]);
    }

    public function update(Request $request, LocalGuideBooking $localGuideBooking)
    {
        $data = $request->validate([
            'status'     => ['nullable', 'string', 'in:new,confirmed,in_progress,done,cancelled'],
            'admin_note' => ['nullable', 'string', 'max:2000'],
        ]);

        $localGuideBooking->fill($data)->save();

        return response()->json(['message' => 'Updated.', 'data' => $localGuideBooking]);
    }

    public function destroy(LocalGuideBooking $localGuideBooking)
    {
        $localGuideBooking->delete();

        return response()->json(['message' => 'Deleted.']);
    }
}
