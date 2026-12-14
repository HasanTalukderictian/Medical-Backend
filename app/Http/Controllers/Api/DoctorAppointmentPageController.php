<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDoctorAppointmentRequest;
use App\Http\Resources\AppointmentSettingResource;
use App\Models\AppointmentSetting;
use App\Models\DoctorAppointment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/**
 * WEBSITE (public, login lage na)
 * GET  /api/doctor-appointment            -> page er lekha + list
 * POST /api/doctor-appointment/requests   -> booking form save (minute e 5 bar)
 */
class DoctorAppointmentPageController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $data = Cache::rememberForever(AppointmentSetting::CACHE_KEY, function () use ($request) {
            return [
                'settings' => (new AppointmentSettingResource(AppointmentSetting::current()))->resolve($request),
            ];
        });

        return response()
            ->json(['status' => true, 'data' => $data])
            ->header('Cache-Control', 'no-cache, must-revalidate');
    }

    public function storeRequest(StoreDoctorAppointmentRequest $request): JsonResponse
    {
        $message = 'Appointment request received. Our team will call you soon.';

        // Lukano "da_trap" field puron kora = bot. Save kori na, kintu bujhte dei na.
        if (filled($request->input('da_trap'))) {
            return response()->json([
                'status' => true,
                'message' => $message,
                'data' => ['ref_code' => DoctorAppointment::newRefCode()],
            ], 201);
        }

        $data = $request->validated();
        $appointment = DoctorAppointment::create([
            'ref_code' => DoctorAppointment::newRefCode(),
            'type' => $data['type'],
            'specialty' => $data['specialty'],
            'country' => $data['type'] === 'in-person' ? ($data['country'] ?? null) : null,
            'preferred_date' => $data['preferred_date'],
            'name' => $data['name'],
            'age' => $data['age'] ?? null,
            'phone' => $data['phone'],
            'email' => ($data['email'] ?? '') !== '' ? $data['email'] : null,
            'notes' => ($data['notes'] ?? '') !== '' ? $data['notes'] : null,
            'status' => 'new',
            'ip' => $request->ip(),
        ]);

        return response()->json([
            'status' => true,
            'message' => $message,
            'data' => ['ref_code' => $appointment->ref_code],
        ], 201);
    }
}
