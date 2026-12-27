<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\PackageQueryResource;
use App\Models\PackageQuery;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * ADMIN > NON MEDICAL > PACKAGE QUERIES
 * GET    /api/admin/package-queries?status=&q=&page=
 * GET    /api/admin/package-queries/export?status=&q=
 * PUT    /api/admin/package-queries/{id}   status / admin_note
 * DELETE /api/admin/package-queries/{id}
 */
class PackageQueryController extends Controller
{
    private const EXPORT_MAX = 2000;

    public function index(Request $request): JsonResponse
    {
        $page = $this->filtered($request)
            ->with('handler:id,name')
            ->orderByRaw("CASE WHEN status = 'new' THEN 0 ELSE 1 END")
            ->latest('id')
            ->paginate(PackageQuery::PER_PAGE);

        return response()->json([
            'status' => true,
            'data' => [
                'items' => PackageQueryResource::collection($page->getCollection())->resolve($request),
                'meta' => [
                    'current_page' => $page->currentPage(),
                    'last_page' => $page->lastPage(),
                    'per_page' => $page->perPage(),
                    'total' => $page->total(),
                ],
                'counts' => $this->counts(),
                'statuses' => PackageQuery::STATUSES,
            ],
        ]);
    }

    public function export(Request $request): JsonResponse
    {
        $items = $this->filtered($request)
            ->with('handler:id,name')
            ->latest('id')
            ->limit(self::EXPORT_MAX)
            ->get();

        return response()->json([
            'status' => true,
            'data' => [
                'items' => PackageQueryResource::collection($items)->resolve($request),
                'limited' => $items->count() >= self::EXPORT_MAX,
            ],
        ]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $data = $request->validate([
            'status' => ['nullable', Rule::in(PackageQuery::STATUSES)],
            'admin_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $item = PackageQuery::findOrFail($id);

        if (array_key_exists('status', $data) && $data['status'] !== null) {
            $item->status = $data['status'];
        }
        if (array_key_exists('admin_note', $data)) {
            $item->admin_note = ($data['admin_note'] ?? '') !== '' ? $data['admin_note'] : null;
        }
        $item->handled_by = $request->user() ? $request->user()->id : null;
        $item->save();

        return response()->json([
            'status' => true,
            'message' => 'Saved successfully',
            'data' => [
                'item' => (new PackageQueryResource($item->fresh('handler')))->resolve($request),
                'counts' => $this->counts(),
            ],
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        PackageQuery::findOrFail($id)->delete();

        return response()->json([
            'status' => true,
            'message' => 'Deleted successfully',
            'data' => ['counts' => $this->counts()],
        ]);
    }

    private function filtered(Request $request): Builder
    {
        $query = PackageQuery::query();

        $status = (string) $request->query('status', '');
        if (in_array($status, PackageQuery::STATUSES, true)) {
            $query->where('status', $status);
        }

        $q = trim((string) $request->query('q', ''));
        if ($q !== '') {
            $like = '%'.str_replace(['\\', '%', '_'], ['\\\\', '\%', '\_'], mb_substr($q, 0, 60)).'%';
            $query->where(function ($w) use ($like) {
                $w->where('name', 'like', $like)
                    ->orWhere('phone', 'like', $like)
                    ->orWhere('ref_code', 'like', $like)
                    ->orWhere('package', 'like', $like);
            });
        }

        return $query;
    }

    private function counts(): array
    {
        $rows = PackageQuery::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $out = ['all' => 0];
        foreach (PackageQuery::STATUSES as $s) {
            $out[$s] = (int) ($rows[$s] ?? 0);
            $out['all'] += $out[$s];
        }

        return $out;
    }
}
