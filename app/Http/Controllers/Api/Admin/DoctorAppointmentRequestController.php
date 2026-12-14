<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateAppointmentRequest;
use App\Http\Resources\DoctorAppointmentResource;
use App\Models\DoctorAppointment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * ADMIN > DOCTOR APPOINTMENT > BOOKINGS (website form theke asha)
 * GET    /api/admin/doctor-appointment/requests?status=new&type=online&q=rahim&page=1
 * GET    /api/admin/doctor-appointment/requests/export?status=new&type=online&q=rahim   (Excel er jonno shob row)
 * PUT    /api/admin/doctor-appointment/requests/{appointment}   status, admin_note
 * DELETE /api/admin/doctor-appointment/requests/{appointment}
 */
class DoctorAppointmentRequestController extends Controller
{
    /** Excel e shorbochcho eto gula row jay */
    public const EXPORT_LIMIT = 5000;

    public function index(Request $request): JsonResponse
    {
        $page = $this->filtered($request)->paginate(DoctorAppointment::PER_PAGE)->withQueryString();

        return response()->json([
            'status' => true,
            'data' => [
                'items' => DoctorAppointmentResource::collection($page->items()),
                'meta' => [
                    'current_page' => $page->currentPage(),
                    'last_page' => $page->lastPage(),
                    'per_page' => $page->perPage(),
                    'total' => $page->total(),
                ],
                'counts' => $this->counts(),
            ],
        ]);
    }

    /** Admin er tab + filter + search onujayi shob booking (Excel file admin page e banano hoy) */
    public function export(Request $request): JsonResponse
    {
        $query = $this->filtered($request);
        $total = (clone $query)->count();
        $items = $query->limit(self::EXPORT_LIMIT)->get();

        return response()->json([
            'status' => true,
            'data' => [
                'items' => DoctorAppointmentResource::collection($items),
                'total' => $total,
                'limit' => self::EXPORT_LIMIT,
            ],
        ]);
    }

    /** ?status=new&type=online&q=rahim -> query (notun gula age) */
    private function filtered(Request $request)
    {
        $status = (string) $request->query('status', 'all');
        $type = (string) $request->query('type', 'all');
        $q = trim((string) $request->query('q', ''));

        $query = DoctorAppointment::with('handler:id,name')->latest('id');
        if (in_array($status, DoctorAppointment::STATUSES, true)) {
            $query->where('status', $status);
        }
        if (in_array($type, DoctorAppointment::TYPES, true)) {
            $query->where('type', $type);
        }
        if ($q !== '') {
            $like = '%'.str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $q).'%';
            $query->where(function ($w) use ($like) {
                $w->where('name', 'like', $like)
                    ->orWhere('phone', 'like', $like)
                    ->orWhere('email', 'like', $like)
                    ->orWhere('ref_code', 'like', $like)
                    ->orWhere('specialty', 'like', $like)
                    ->orWhere('country', 'like', $like);
            });
        }

        return $query;
    }

    public function update(UpdateAppointmentRequest $request, DoctorAppointment $appointment): JsonResponse
    {
        $data = $request->validated();
        $values = ['handled_by' => $request->user()->id];
        if (array_key_exists('status', $data)) {
            $values['status'] = $data['status'];
        }
        if (array_key_exists('admin_note', $data)) {
            $values['admin_note'] = $data['admin_note'] === '' ? null : $data['admin_note'];
        }
        $appointment->update($values);

        return response()->json([
            'status' => true,
            'message' => 'Appointment updated',
            'data' => new DoctorAppointmentResource($appointment->fresh('handler')),
            'counts' => $this->counts(),
        ]);
    }

    public function destroy(DoctorAppointment $appointment): JsonResponse
    {
        $appointment->delete();

        return response()->json([
            'status' => true,
            'message' => 'Appointment deleted',
            'counts' => $this->counts(),
        ]);
    }

    /** { all, new, confirmed, completed, cancelled } */
    private function counts(): array
    {
        $rows = DoctorAppointment::selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');
        $out = ['all' => 0];
        foreach (DoctorAppointment::STATUSES as $s) {
            $out[$s] = (int) ($rows[$s] ?? 0);
            $out['all'] += $out[$s];
        }

        return $out;
    }
}
