<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateContactMessageRequest;
use App\Http\Resources\ContactMessageResource;
use App\Models\ContactMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * ADMIN > CONTACT PAGE > MESSAGES (website form theke asha)
 * GET    /api/admin/contact-page/messages?status=new&q=rahim&page=1
 * GET    /api/admin/contact-page/messages/export?status=&q=     (Excel er jonno shob row)
 * PUT    /api/admin/contact-page/messages/{id}      status, admin_note
 * DELETE /api/admin/contact-page/messages/{id}
 */
class ContactMessageController extends Controller
{
    /** Excel e shorbochcho eto gula row jay */
    public const EXPORT_LIMIT = 5000;

    public function index(Request $request): JsonResponse
    {
        $page = $this->filtered($request)->paginate(ContactMessage::PER_PAGE)->withQueryString();

        return response()->json([
            'status' => true,
            'data' => [
                'items' => ContactMessageResource::collection($page->items()),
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
                'items' => ContactMessageResource::collection($items),
                'total' => $total,
                'limit' => self::EXPORT_LIMIT,
            ],
        ]);
    }

    public function update(UpdateContactMessageRequest $request, ContactMessage $contactMessage): JsonResponse
    {
        $data = $request->validated();
        $values = ['handled_by' => $request->user()->id];
        if (array_key_exists('status', $data)) {
            $values['status'] = $data['status'];
        }
        if (array_key_exists('admin_note', $data)) {
            $values['admin_note'] = $data['admin_note'] === '' ? null : $data['admin_note'];
        }
        $contactMessage->update($values);

        return response()->json([
            'status' => true,
            'message' => 'Message updated',
            'data' => new ContactMessageResource($contactMessage->fresh('handler')),
            'counts' => $this->counts(),
        ]);
    }

    public function destroy(ContactMessage $contactMessage): JsonResponse
    {
        $contactMessage->delete();

        return response()->json([
            'status' => true,
            'message' => 'Message deleted',
            'counts' => $this->counts(),
        ]);
    }

    /** ?status=new&q=rahim -> query (notun gula age) */
    private function filtered(Request $request)
    {
        $status = (string) $request->query('status', 'all');
        $q = trim((string) $request->query('q', ''));

        $query = ContactMessage::with('handler:id,name')->latest('id');
        if (in_array($status, ContactMessage::STATUSES, true)) {
            $query->where('status', $status);
        }
        if ($q !== '') {
            $like = '%'.str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $q).'%';
            $query->where(function ($w) use ($like) {
                $w->where('name', 'like', $like)
                    ->orWhere('phone', 'like', $like)
                    ->orWhere('email', 'like', $like)
                    ->orWhere('ref_code', 'like', $like)
                    ->orWhere('subject', 'like', $like)
                    ->orWhere('message', 'like', $like);
            });
        }

        return $query;
    }

    /** { all, new, replied, closed } */
    private function counts(): array
    {
        $rows = ContactMessage::selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');
        $out = ['all' => 0];
        foreach (ContactMessage::STATUSES as $s) {
            $out[$s] = (int) ($rows[$s] ?? 0);
            $out['all'] += $out[$s];
        }

        return $out;
    }
}
