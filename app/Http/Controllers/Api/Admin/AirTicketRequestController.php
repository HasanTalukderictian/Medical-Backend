<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateAirTicketRequestRequest;
use App\Http\Resources\AirTicketRequestResource;
use App\Models\AirTicketRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * ADMIN > AIR TICKET > website theke asha flight request
 * GET    /api/admin/air-ticket/requests?status=new&q=rahim&page=1
 * PUT    /api/admin/air-ticket/requests/{id}   status / admin_note
 * DELETE /api/admin/air-ticket/requests/{id}
 */
class AirTicketRequestController extends Controller
{
    public const PER_PAGE = 20;

    public function index(Request $request): JsonResponse
    {
        $query = AirTicketRequest::query()->latest('id');

        $status = (string) $request->query('status', '');
        if (in_array($status, AirTicketRequest::STATUSES, true)) {
            $query->where('status', $status);
        }

        $q = trim((string) $request->query('q', ''));
        if ($q !== '') {
            $like = '%'.str_replace(['\\', '%', '_'], ['\\\\', '\%', '\_'], mb_substr($q, 0, 60)).'%';
            $query->where(function ($w) use ($like) {
                $w->where('name', 'like', $like)
                    ->orWhere('phone', 'like', $like)
                    ->orWhere('from_city', 'like', $like)
                    ->orWhere('to_city', 'like', $like);
            });
        }

        $page = $query->paginate(self::PER_PAGE);

        return response()->json([
            'status' => true,
            'data' => AirTicketRequestResource::collection($page->items()),
            'meta' => [
                'current_page' => $page->currentPage(),
                'last_page' => $page->lastPage(),
                'per_page' => $page->perPage(),
                'total' => $page->total(),
            ],
            'counts' => AirTicketController::counts(),
        ]);
    }

    public function update(UpdateAirTicketRequestRequest $request, int $id): JsonResponse
    {
        $item = AirTicketRequest::findOrFail($id);
        $data = $request->validated();

        $values = [];
        if (array_key_exists('status', $data)) {
            $values['status'] = $data['status'];
        }
        if (array_key_exists('admin_note', $data)) {
            $values['admin_note'] = $data['admin_note'] === '' ? null : $data['admin_note'];
        }
        $item->update($values);

        return response()->json([
            'status' => true,
            'message' => 'Saved successfully',
            'data' => new AirTicketRequestResource($item->fresh()),
            'counts' => AirTicketController::counts(),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        AirTicketRequest::findOrFail($id)->delete();

        return response()->json([
            'status' => true,
            'message' => 'Deleted successfully',
            'counts' => AirTicketController::counts(),
        ]);
    }
}
