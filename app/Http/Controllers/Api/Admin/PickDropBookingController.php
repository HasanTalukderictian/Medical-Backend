<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdatePickDropBookingRequest;
use App\Http\Resources\PickDropBookingResource;
use App\Models\PickDropBooking;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * ADMIN > NON MEDICAL > PICK & DROP
 * GET    /api/admin/pick-drop/bookings?status=&trip=&when=&q=&page=
 *        when = today | upcoming | past
 * GET    /api/admin/pick-drop/bookings/export?status=&trip=&when=&q=   (CSV er jonno, max 2000)
 * PUT    /api/admin/pick-drop/bookings/{id}   status / driver_name / driver_phone / fare / admin_note
 * DELETE /api/admin/pick-drop/bookings/{id}
 */
class PickDropBookingController extends Controller
{
    private const EXPORT_MAX = 2000;

    public function index(Request $request): JsonResponse
    {
        $page = $this->filtered($request)
            ->with('handler:id,name')
            ->orderByRaw("CASE WHEN status = 'new' THEN 0 ELSE 1 END")
            ->latest('id')
            ->paginate(PickDropBooking::PER_PAGE);

        return response()->json([
            'status' => true,
            'data' => [
                'items' => PickDropBookingResource::collection($page->getCollection())->resolve($request),
                'meta' => [
                    'current_page' => $page->currentPage(),
                    'last_page' => $page->lastPage(),
                    'per_page' => $page->perPage(),
                    'total' => $page->total(),
                ],
                'counts' => $this->counts(),
                'statuses' => PickDropBooking::STATUSES,
                'trips' => PickDropBooking::TRIPS,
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
                'items' => PickDropBookingResource::collection($items)->resolve($request),
                'limited' => $items->count() >= self::EXPORT_MAX,
            ],
        ]);
    }

    public function update(UpdatePickDropBookingRequest $request, int $id): JsonResponse
    {
        $item = PickDropBooking::findOrFail($id);
        $data = $request->validated();

        $values = [];
        if (array_key_exists('status', $data)) {
            $values['status'] = $data['status'];
        }
        foreach (['driver_name', 'driver_phone', 'admin_note'] as $k) {
            if (array_key_exists($k, $data)) {
                $values[$k] = ($data[$k] ?? '') !== '' ? $data[$k] : null;
            }
        }
        if (array_key_exists('fare', $data)) {
            $values['fare'] = ($data['fare'] ?? '') !== '' ? $data['fare'] : null;
        }
        $values['handled_by'] = $request->user() ? $request->user()->id : null;

        $item->update($values);

        return response()->json([
            'status' => true,
            'message' => 'Saved successfully',
            'data' => [
                'item' => (new PickDropBookingResource($item->fresh('handler')))->resolve($request),
                'counts' => $this->counts(),
            ],
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        PickDropBooking::findOrFail($id)->delete();

        return response()->json([
            'status' => true,
            'message' => 'Deleted successfully',
            'data' => ['counts' => $this->counts()],
        ]);
    }

    /** status / trip / when / q filter */
    private function filtered(Request $request): Builder
    {
        $query = PickDropBooking::query();

        $status = (string) $request->query('status', '');
        if (in_array($status, PickDropBooking::STATUSES, true)) {
            $query->where('status', $status);
        }

        $trip = (string) $request->query('trip', '');
        if (in_array($trip, PickDropBooking::TRIPS, true)) {
            $query->where('trip', $trip);
        }

        $today = now()->toDateString();
        $when = (string) $request->query('when', '');
        if ($when === 'today') {
            $query->whereDate('travel_date', $today);
        } elseif ($when === 'upcoming') {
            $query->whereDate('travel_date', '>=', $today);
        } elseif ($when === 'past') {
            $query->whereDate('travel_date', '<', $today);
        }

        $q = trim((string) $request->query('q', ''));
        if ($q !== '') {
            $like = '%'.str_replace(['\\', '%', '_'], ['\\\\', '\%', '\_'], mb_substr($q, 0, 60)).'%';
            $query->where(function ($w) use ($like) {
                $w->where('name', 'like', $like)
                    ->orWhere('phone', 'like', $like)
                    ->orWhere('ref_code', 'like', $like)
                    ->orWhere('flight', 'like', $like)
                    ->orWhere('city', 'like', $like)
                    ->orWhere('place', 'like', $like)
                    ->orWhere('driver_name', 'like', $like);
            });
        }

        return $query;
    }

    /** Tab / card er hishab. "new" = menu badge */
    private function counts(): array
    {
        $rows = PickDropBooking::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $out = ['all' => 0];
        foreach (PickDropBooking::STATUSES as $s) {
            $out[$s] = (int) ($rows[$s] ?? 0);
            $out['all'] += $out[$s];
        }
        $out['today'] = PickDropBooking::query()
            ->whereDate('travel_date', now()->toDateString())
            ->whereNotIn('status', ['cancelled'])
            ->count();

        return $out;
    }
}
