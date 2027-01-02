<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreInterpreterBookingRequest;
use App\Models\InterpreterBooking;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class InterpreterBookingController extends Controller
{
    /* ---------- PUBLIC: website booking form submit ---------- */
    public function store(StoreInterpreterBookingRequest $request)
    {
        $data = $request->validated();

        $booking = InterpreterBooking::create([
            'ref'       => 'IP-' . strtoupper(Str::random(6)),
            'name'      => $data['name'],
            'phone'     => $data['phone'],
            'from_lang' => $data['from'] ?? null,
            'to_lang'   => $data['to'] ?? null,
            'mode'      => $data['mode'] ?? 'person',
            'city'      => $data['city'] ?? null,
            'hospital'  => $data['hospital'] ?? null,
            'date'      => $data['date'] ?? null,
            'duration'  => $data['duration'] ?? null,
            'female'    => (bool) ($data['female'] ?? false),
            'notes'     => $data['notes'] ?? null,
            'status'    => 'new',
        ]);

        return response()->json([
            'message' => 'Booking request received.',
            'ref'     => $booking->ref,
            'data'    => $booking,
        ], 201);
    }

    /* ---------- ADMIN: list ---------- */
    public function index(Request $request)
    {
        $q = InterpreterBooking::query()->latest();

        if ($status = $request->query('status')) {
            $q->where('status', $status);
        }
        if ($search = trim((string) $request->query('search'))) {
            $q->where(function ($w) use ($search) {
                $w->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('ref', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhere('hospital', 'like', "%{$search}%");
            });
        }

        return response()->json($q->paginate(15));
    }

    public function show(InterpreterBooking $interpreterBooking)
    {
        return response()->json(['data' => $interpreterBooking]);
    }

    public function update(Request $request, InterpreterBooking $interpreterBooking)
    {
        $data = $request->validate([
            'status'     => ['nullable', 'string', 'in:new,confirmed,in_progress,done,cancelled'],
            'admin_note' => ['nullable', 'string', 'max:2000'],
        ]);

        $interpreterBooking->fill($data)->save();

        return response()->json(['message' => 'Updated.', 'data' => $interpreterBooking]);
    }

    public function destroy(InterpreterBooking $interpreterBooking)
    {
        $interpreterBooking->delete();

        return response()->json(['message' => 'Deleted.']);
    }
}
