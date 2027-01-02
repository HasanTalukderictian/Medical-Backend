<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTransportBookingRequest;
use App\Models\TransportBooking;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TransportBookingController extends Controller
{
    /* ---------- PUBLIC: website booking form submit ---------- */
    public function store(StoreTransportBookingRequest $request)
    {
        $data = $request->validated();
        $data['ref'] = 'TR-' . strtoupper(Str::random(6));
        $data['status'] = 'new';

        $booking = TransportBooking::create($data);

        return response()->json([
            'message' => 'Booking request received.',
            'ref'     => $booking->ref,
            'data'    => $booking,
        ], 201);
    }

    /* ---------- ADMIN: list (filter + search + paginate) ---------- */
    public function index(Request $request)
    {
        $q = TransportBooking::query()->latest();

        if ($status = $request->query('status')) {
            $q->where('status', $status);
        }

        if ($search = trim((string) $request->query('search'))) {
            $q->where(function ($w) use ($search) {
                $w->where('patient', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('ref', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhere('hospital', 'like', "%{$search}%");
            });
        }

        return response()->json($q->paginate(15));
    }

    public function show(TransportBooking $transportBooking)
    {
        return response()->json(['data' => $transportBooking]);
    }

    /* ---------- ADMIN: update status / note ---------- */
    public function update(Request $request, TransportBooking $transportBooking)
    {
        $data = $request->validate([
            'status'     => ['nullable', 'string', 'in:new,confirmed,in_progress,done,cancelled'],
            'admin_note' => ['nullable', 'string', 'max:2000'],
        ]);

        $transportBooking->fill($data)->save();

        return response()->json(['message' => 'Updated.', 'data' => $transportBooking]);
    }

    public function destroy(TransportBooking $transportBooking)
    {
        $transportBooking->delete();

        return response()->json(['message' => 'Deleted.']);
    }
}
