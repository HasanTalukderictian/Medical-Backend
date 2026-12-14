<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateMedicineRequestRequest;
use App\Http\Resources\MedicineRequestResource;
use App\Models\MedicineRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;

/**
 * ADMIN > MEDICINE > REQUESTS (website form theke asha)
 * GET    /api/admin/medicine/requests?status=new&urgency=urgent&q=rahim&page=1
 * GET    /api/admin/medicine/requests/export?status=&urgency=&q=        (Excel er jonno shob row)
 * GET    /api/admin/medicine/requests/{id}/files/{index}/link            (5 minute er prescription link)
 * PUT    /api/admin/medicine/requests/{id}      status, admin_note
 * DELETE /api/admin/medicine/requests/{id}      (prescription file o muche)
 *
 * GET    /api/medicine/prescription/{id}/{index}?signature=...           (signed link, file dekhay)
 */
class MedicineRequestController extends Controller
{
    /** Excel e shorbochcho eto gula row jay */
    public const EXPORT_LIMIT = 5000;

    /** Prescription link koto minute kaj kore */
    public const LINK_MINUTES = 5;

    public function index(Request $request): JsonResponse
    {
        $page = $this->filtered($request)->paginate(MedicineRequest::PER_PAGE)->withQueryString();

        return response()->json([
            'status' => true,
            'data' => [
                'items' => MedicineRequestResource::collection($page->items()),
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

    public function export(Request $request): JsonResponse
    {
        $query = $this->filtered($request);
        $total = (clone $query)->count();
        $items = $query->limit(self::EXPORT_LIMIT)->get();

        return response()->json([
            'status' => true,
            'data' => [
                'items' => MedicineRequestResource::collection($items),
                'total' => $total,
                'limit' => self::EXPORT_LIMIT,
            ],
        ]);
    }

    /** Admin page eta diye 5 minute er link nay, tarpor notun tab e khole */
    public function fileLink(MedicineRequest $medicineRequest, int $index): JsonResponse
    {
        $files = (array) $medicineRequest->prescriptions;
        abort_unless(isset($files[$index]), 404, 'File not found.');

        $url = URL::temporarySignedRoute(
            'medicine.prescription',
            now()->addMinutes(self::LINK_MINUTES),
            ['medicineRequest' => $medicineRequest->id, 'index' => $index]
        );

        return response()->json(['status' => true, 'data' => ['url' => $url]]);
    }

    /** Signed link (route e 'signed' middleware) -> file browser e dekhay */
    public function showFile(MedicineRequest $medicineRequest, int $index)
    {
        $files = (array) $medicineRequest->prescriptions;
        abort_unless(isset($files[$index]), 404);
        $f = $files[$index];
        abort_unless(Storage::disk(MedicineRequest::DISK)->exists($f['path']), 404);

        return Storage::disk(MedicineRequest::DISK)->response($f['path'], $f['name'], [
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /** ?status=new&urgency=urgent&q=rahim -> query (notun gula age) */
    private function filtered(Request $request)
    {
        $status = (string) $request->query('status', 'all');
        $urgency = (string) $request->query('urgency', 'all');
        $q = trim((string) $request->query('q', ''));

        $query = MedicineRequest::with('handler:id,name')->latest('id');
        if (in_array($status, MedicineRequest::STATUSES, true)) {
            $query->where('status', $status);
        }
        if (in_array($urgency, MedicineRequest::URGENCIES, true)) {
            $query->where('urgency', $urgency);
        }
        if ($q !== '') {
            $like = '%'.str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $q).'%';
            $query->where(function ($w) use ($like) {
                $w->where('name', 'like', $like)
                    ->orWhere('phone', 'like', $like)
                    ->orWhere('email', 'like', $like)
                    ->orWhere('ref_code', 'like', $like)
                    ->orWhere('district', 'like', $like)
                    ->orWhere('doctor', 'like', $like)
                    ->orWhere('medicines', 'like', $like);
            });
        }

        return $query;
    }

    public function update(UpdateMedicineRequestRequest $request, MedicineRequest $medicineRequest): JsonResponse
    {
        $data = $request->validated();
        $values = ['handled_by' => $request->user()->id];
        if (array_key_exists('status', $data)) {
            $values['status'] = $data['status'];
        }
        if (array_key_exists('admin_note', $data)) {
            $values['admin_note'] = $data['admin_note'] === '' ? null : $data['admin_note'];
        }
        $medicineRequest->update($values);

        return response()->json([
            'status' => true,
            'message' => 'Request updated',
            'data' => new MedicineRequestResource($medicineRequest->fresh('handler')),
            'counts' => $this->counts(),
        ]);
    }

    public function destroy(MedicineRequest $medicineRequest): JsonResponse
    {
        $medicineRequest->delete(); // model prescription file o muche

        return response()->json([
            'status' => true,
            'message' => 'Request deleted',
            'counts' => $this->counts(),
        ]);
    }

    /** { all, new, quoted, ordered, delivered, cancelled } */
    private function counts(): array
    {
        $rows = MedicineRequest::selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');
        $out = ['all' => 0];
        foreach (MedicineRequest::STATUSES as $s) {
            $out[$s] = (int) ($rows[$s] ?? 0);
            $out['all'] += $out[$s];
        }

        return $out;
    }
}
