<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\EventRequest;
use App\Http\Resources\EventResource;
use App\Models\Event;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * ADMIN > MEDIA > EVENTS
 * GET    /api/admin/events?status=&type=&q=&page=   list + tab er hishab + limits
 *        status = all | running | upcoming | past | hidden
 * POST   /api/admin/events            notun event (picture shoho)
 * PUT    /api/admin/events/{event}    edit / show-hide
 * DELETE /api/admin/events/{event}    picture o muche jay
 */
class EventController extends Controller
{
    private const PER_PAGE = 12;

    public function index(Request $request): JsonResponse
    {
        $status = (string) $request->query('status', 'all');
        $type = trim((string) $request->query('type', ''));
        $q = trim((string) $request->query('q', ''));

        $query = Event::query();
        if (in_array($status, Event::STATUSES, true)) {
            $query->status($status);
        }
        if ($type !== '') {
            $query->where('type', $type);
        }
        if ($q !== '') {
            $query->search(mb_substr($q, 0, 100));
        }

        // Live / Upcoming: kachher ta age. Past / All: notun ta age.
        if ($status === 'running') {
            $query->orderBy('end_at');
        } elseif ($status === 'upcoming') {
            $query->orderBy('start_at');
        } else {
            $query->orderByDesc('start_at');
        }
        $page = $query->orderByDesc('id')->paginate(self::PER_PAGE);

        return response()->json([
            'status' => true,
            'data' => [
                'items' => EventResource::collection($page->getCollection())->resolve($request),
                'meta' => [
                    'current_page' => $page->currentPage(),
                    'last_page' => $page->lastPage(),
                    'per_page' => $page->perPage(),
                    'total' => $page->total(),
                ],
                'counts' => self::counts(),
                'limits' => self::limits(),
            ],
        ]);
    }

    public function store(EventRequest $request): JsonResponse
    {
        $values = $this->values($request);
        $values['is_active'] = $request->boolean('is_active', true);
        if ($request->hasFile('image')) {
            $values['image'] = $request->file('image')->store(Event::IMAGE_DIR, 'public');
        }
        $values['updated_by'] = $request->user()->id;

        $event = Event::create($values);

        return response()->json([
            'status' => true,
            'message' => 'Event added successfully',
            'data' => [
                'item' => (new EventResource($event->fresh()))->resolve($request),
                'counts' => self::counts(),
            ],
        ], 201);
    }

    public function update(EventRequest $request, Event $event): JsonResponse
    {
        $values = $this->values($request);
        if ($request->has('is_active')) {
            $values['is_active'] = $request->boolean('is_active');
        }

        // Notun picture: ager ta muche notun ta. remove_image=1: picture chara.
        $disk = Storage::disk('public');
        if ($request->hasFile('image')) {
            $old = $event->image;
            $values['image'] = $request->file('image')->store(Event::IMAGE_DIR, 'public');
            if ($old) {
                $disk->delete($old);
            }
        } elseif ($request->boolean('remove_image') && $event->image) {
            $disk->delete($event->image);
            $values['image'] = null;
        }

        $values['updated_by'] = $request->user()->id;
        $event->fill($values)->save();

        return response()->json([
            'status' => true,
            'message' => 'Event saved successfully',
            'data' => [
                'item' => (new EventResource($event->fresh()))->resolve($request),
                'counts' => self::counts(),
            ],
        ]);
    }

    public function destroy(Event $event): JsonResponse
    {
        $event->delete();

        return response()->json([
            'status' => true,
            'message' => 'Event deleted successfully',
            'data' => ['counts' => self::counts()],
        ]);
    }

    /** Validated data theke table er field (khali lekha = null) */
    private function values(EventRequest $request): array
    {
        $data = $request->validated();
        $keys = ['title', 'type', 'mode', 'start_at', 'end_at', 'location', 'city', 'description', 'host', 'fee', 'seats', 'booked', 'attended', 'link', 'agenda'];
        $values = [];
        foreach ($keys as $key) {
            if (array_key_exists($key, $data)) {
                $values[$key] = $data[$key] === '' ? null : $data[$key];
            }
        }
        if (array_key_exists('agenda', $values) && empty($values['agenda'])) {
            $values['agenda'] = null;
        }

        // Online: city lage na. In-person: link lage na.
        $mode = $values['mode'] ?? null;
        if ($mode === 'Online') {
            $values['city'] = null;
        } elseif ($mode === 'In-person') {
            $values['link'] = null;
        }

        return $values;
    }

    /** Tab er hishab */
    public static function counts(): array
    {
        $out = ['all' => Event::count()];
        foreach (Event::STATUSES as $status) {
            $out[$status] = Event::query()->status($status)->count();
        }

        return $out;
    }

    public static function limits(): array
    {
        return [
            'types' => Event::TYPES,
            'modes' => Event::MODES,
            'image_kb' => Event::IMAGE_MAX_KB,
            'agenda_max' => Event::AGENDA_MAX,
            'agenda_length' => Event::AGENDA_LENGTH,
        ];
    }
}
