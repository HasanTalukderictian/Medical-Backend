<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateAppointmentSettingsRequest;
use App\Http\Resources\AppointmentSettingResource;
use App\Models\AppointmentSetting;
use App\Models\DoctorAppointment;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

/**
 * ADMIN > MEDICAL SERVICES > DOCTOR APPOINTMENT
 * GET /api/admin/doctor-appointment            -> page er lekha + notun booking koyta + limits
 * PUT /api/admin/doctor-appointment/settings   -> page er lekha
 */
class DoctorAppointmentController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'status' => true,
            'data' => [
                'settings' => new AppointmentSettingResource(AppointmentSetting::current()),
                'new_requests' => DoctorAppointment::where('status', 'new')->count(),
                'limits' => [
                    'max_specialties' => AppointmentSetting::MAX_SPECIALTIES,
                    'max_countries' => AppointmentSetting::MAX_COUNTRIES,
                    'max_how_steps' => AppointmentSetting::MAX_HOW_STEPS,
                    'max_bring_points' => AppointmentSetting::MAX_BRING_POINTS,
                    'min_booking_days' => AppointmentSetting::MIN_BOOKING_DAYS,
                    'max_booking_days' => AppointmentSetting::MAX_BOOKING_DAYS,
                ],
            ],
        ]);
    }

    public function updateSettings(UpdateAppointmentSettingsRequest $request): JsonResponse
    {
        $data = $request->validated();

        $setting = DB::transaction(function () use ($data, $request) {
            $setting = AppointmentSetting::query()->lockForUpdate()->first()
                ?? new AppointmentSetting(AppointmentSetting::defaults());

            $values = [];
            foreach (AppointmentSetting::FIELDS as $key) {
                if (array_key_exists($key, $data)) {
                    $v = $data[$key];
                    $values[$key] = $v === '' ? null : $v;
                }
            }
            foreach (AppointmentSetting::LIST_FIELDS as $key) {
                if (array_key_exists($key, $data)) {
                    $values[$key] = array_values($data[$key]);
                }
            }
            if (array_key_exists('online_enabled', $data)) {
                $values['online_enabled'] = $request->boolean('online_enabled');
            }
            if (array_key_exists('booking_days', $data)) {
                $values['booking_days'] = (int) $data['booking_days'];
            }

            $values['updated_by'] = $request->user()->id;
            $setting->fill($values)->save();

            return $setting;
        });

        return response()->json([
            'status' => true,
            'message' => 'Doctor Appointment page saved successfully',
            'data' => new AppointmentSettingResource($setting->fresh()),
        ]);
    }
}
