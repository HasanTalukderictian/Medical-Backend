<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateConsultationLeadRequest;
use App\Http\Resources\ConsultationLeadResource;
use App\Models\ConsultationRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * ADMIN > MEDICAL CONSULTATION > CALL-BACK REQUESTS (website form theke asha)
 * GET    /api/admin/medical-consultation/requests?status=new&q=rahim&page=1
 * GET    /api/admin/medical-consultation/requests/export?status=new&q=rahim   (Excel er jonno shob row, page chara)
 * PUT    /api/admin/medical-consultation/requests/{lead}   status, admin_note
 * DELETE /api/admin/medical-consultation/requests/{lead}
 */
class ConsultationLeadController extends Controller
{
    /** Excel e shorbochcho eto gula row jay */
    public const EXPORT_LIMIT = 5000;

    public function index(Request $request): JsonResponse
    {
        $page = $this->filtered($request)->paginate(ConsultationRequest::PER_PAGE)->withQueryString();

        return response()->json([
            'status' => true,
            'data' => [
                'items' => ConsultationLeadResource::collection($page->items()),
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

    /** Admin er tab + search onujayi shob request (Excel file admin page e banano hoy) */
    public function export(Request $request): JsonResponse
    {
        $query = $this->filtered($request);
        $total = (clone $query)->count();
        $items = $query->limit(self::EXPORT_LIMIT)->get();

        return response()->json([
            'status' => true,
            'data' => [
                'items' => ConsultationLeadResource::collection($items),
                'total' => $total,
                'limit' => self::EXPORT_LIMIT,
            ],
        ]);
    }

    /** ?status=new&q=rahim -> query (notun gula age) */
    private function filtered(Request $request)
    {
        $status = (string) $request->query('status', 'all');
        $q = trim((string) $request->query('q', ''));

        $query = ConsultationRequest::with('handler:id,name')->latest('id');
        if (in_array($status, ConsultationRequest::STATUSES, true)) {
            $query->where('status', $status);
        }
        if ($q !== '') {
            $like = '%'.str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $q).'%';
            $query->where(function ($w) use ($like) {
                $w->where('name', 'like', $like)
                    ->orWhere('phone', 'like', $like)
                    ->orWhere('specialty', 'like', $like);
            });
        }

        return $query;
    }

    public function update(UpdateConsultationLeadRequest $request, ConsultationRequest $lead): JsonResponse
    {
        $data = $request->validated();
        $values = ['handled_by' => $request->user()->id];
        if (array_key_exists('status', $data)) {
            $values['status'] = $data['status'];
        }
        if (array_key_exists('admin_note', $data)) {
            $values['admin_note'] = $data['admin_note'] === '' ? null : $data['admin_note'];
        }
        $lead->update($values);

        return response()->json([
            'status' => true,
            'message' => 'Request updated',
            'data' => new ConsultationLeadResource($lead->fresh('handler')),
            'counts' => $this->counts(),
        ]);
    }

    public function destroy(ConsultationRequest $lead): JsonResponse
    {
        $lead->delete();

        return response()->json([
            'status' => true,
            'message' => 'Request deleted',
            'counts' => $this->counts(),
        ]);
    }

    /** { all, new, contacted, booked, closed } */
    private function counts(): array
    {
        $rows = ConsultationRequest::selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');
        $out = ['all' => 0];
        foreach (ConsultationRequest::STATUSES as $s) {
            $out[$s] = (int) ($rows[$s] ?? 0);
            $out['all'] += $out[$s];
        }

        return $out;
    }
}
