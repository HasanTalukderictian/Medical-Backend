<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateAirRequestRequest;
use App\Http\Resources\AirRequestResource;
use App\Models\AirAmbulanceRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * ADMIN > AIR AMBULANCE > REQUESTS (website form theke asha)
 * GET    /api/admin/air-ambulance/requests?status=new&urgency=emergency&q=rahim&page=1
 * GET    /api/admin/air-ambulance/requests/export?status=new&urgency=emergency&q=rahim   (Excel er jonno shob row)
 * PUT    /api/admin/air-ambulance/requests/{airRequest}   status, admin_note
 * DELETE /api/admin/air-ambulance/requests/{airRequest}
 */
class AirRequestController extends Controller
{
    /** Excel e shorbochcho eto gula row jay */
    public const EXPORT_LIMIT = 5000;

    public function index(Request $request): JsonResponse
    {
        $page = $this->filtered($request)->paginate(AirAmbulanceRequest::PER_PAGE)->withQueryString();

        return response()->json([
            'status' => true,
            'data' => [
                'items' => AirRequestResource::collection($page->items()),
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

    /** Admin er tab + filter + search onujayi shob request (Excel file admin page e banano hoy) */
    public function export(Request $request): JsonResponse
    {
        $query = $this->filtered($request);
        $total = (clone $query)->count();
        $items = $query->limit(self::EXPORT_LIMIT)->get();

        return response()->json([
            'status' => true,
            'data' => [
                'items' => AirRequestResource::collection($items),
                'total' => $total,
                'limit' => self::EXPORT_LIMIT,
            ],
        ]);
    }

    /** ?status=new&urgency=emergency&q=rahim -> query (notun gula age) */
    private function filtered(Request $request)
    {
        $status = (string) $request->query('status', 'all');
        $urgency = (string) $request->query('urgency', 'all');
        $q = trim((string) $request->query('q', ''));

        $query = AirAmbulanceRequest::with('handler:id,name')->latest('id');
        if (in_array($status, AirAmbulanceRequest::STATUSES, true)) {
            $query->where('status', $status);
        }
        if (in_array($urgency, AirAmbulanceRequest::URGENCIES, true)) {
            $query->where('urgency', $urgency);
        }
        if ($q !== '') {
            $like = '%'.str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $q).'%';
            $query->where(function ($w) use ($like) {
                $w->where('name', 'like', $like)
                    ->orWhere('phone', 'like', $like)
                    ->orWhere('ref_code', 'like', $like)
                    ->orWhere('from_location', 'like', $like)
                    ->orWhere('to_location', 'like', $like)
                    ->orWhere('service', 'like', $like);
            });
        }

        return $query;
    }

    public function update(UpdateAirRequestRequest $request, AirAmbulanceRequest $airRequest): JsonResponse
    {
        $data = $request->validated();
        $values = ['handled_by' => $request->user()->id];
        if (array_key_exists('status', $data)) {
            $values['status'] = $data['status'];
        }
        if (array_key_exists('admin_note', $data)) {
            $values['admin_note'] = $data['admin_note'] === '' ? null : $data['admin_note'];
        }
        $airRequest->update($values);

        return response()->json([
            'status' => true,
            'message' => 'Request updated',
            'data' => new AirRequestResource($airRequest->fresh('handler')),
            'counts' => $this->counts(),
        ]);
    }

    public function destroy(AirAmbulanceRequest $airRequest): JsonResponse
    {
        $airRequest->delete();

        return response()->json([
            'status' => true,
            'message' => 'Request deleted',
            'counts' => $this->counts(),
        ]);
    }

    /** { all, new, contacted, completed, cancelled } */
    private function counts(): array
    {
        $rows = AirAmbulanceRequest::selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');
        $out = ['all' => 0];
        foreach (AirAmbulanceRequest::STATUSES as $s) {
            $out[$s] = (int) ($rows[$s] ?? 0);
            $out['all'] += $out[$s];
        }

        return $out;
    }
}
