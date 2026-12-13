<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateAccommodationBookingRequest;
use App\Http\Resources\AccommodationBookingResource;
use App\Models\AccommodationBooking;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * ADMIN > MEDICAL ACCOMMODATION > REQUESTS (website form theke asha)
 * GET    /api/admin/medical-accommodation/bookings?status=new&q=rahim&page=1
 * PUT    /api/admin/medical-accommodation/bookings/{booking}   status, admin_note
 * DELETE /api/admin/medical-accommodation/bookings/{booking}
 */
class AccommodationBookingController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $status = (string) $request->query('status', 'all');
        $q = trim((string) $request->query('q', ''));

        $query = AccommodationBooking::with('handler:id,name')->latest('id');
        if (in_array($status, AccommodationBooking::STATUSES, true)) {
            $query->where('status', $status);
        }
        if ($q !== '') {
            $like = '%'.str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $q).'%';
            $query->where(function ($w) use ($like) {
                $w->where('name', 'like', $like)
                    ->orWhere('phone', 'like', $like)
                    ->orWhere('city', 'like', $like)
                    ->orWhere('stay_type', 'like', $like);
            });
        }

        $page = $query->paginate(AccommodationBooking::PER_PAGE)->withQueryString();

        return response()->json([
            'status' => true,
            'data' => [
                'items' => AccommodationBookingResource::collection($page->items()),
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

    public function update(UpdateAccommodationBookingRequest $request, AccommodationBooking $booking): JsonResponse
    {
        $data = $request->validated();
        $values = ['handled_by' => $request->user()->id];
        if (array_key_exists('status', $data)) {
            $values['status'] = $data['status'];
        }
        if (array_key_exists('admin_note', $data)) {
            $values['admin_note'] = $data['admin_note'] === '' ? null : $data['admin_note'];
        }
        $booking->update($values);

        return response()->json([
            'status' => true,
            'message' => 'Request updated',
            'data' => new AccommodationBookingResource($booking->fresh('handler')),
            'counts' => $this->counts(),
        ]);
    }

    public function destroy(AccommodationBooking $booking): JsonResponse
    {
        $booking->delete();

        return response()->json([
            'status' => true,
            'message' => 'Request deleted',
            'counts' => $this->counts(),
        ]);
    }

    /** { all, new, contacted, booked, closed } */
    private function counts(): array
    {
        $rows = AccommodationBooking::selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');
        $out = ['all' => 0];
        foreach (AccommodationBooking::STATUSES as $s) {
            $out[$s] = (int) ($rows[$s] ?? 0);
            $out['all'] += $out[$s];
        }

        return $out;
    }
}
