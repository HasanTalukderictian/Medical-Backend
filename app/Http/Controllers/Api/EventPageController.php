<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\EventResource;
use App\Models\Event;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/**
 * WEBSITE (public, login lage na)
 * GET /api/events -> on thaka event (notun theke purono). Live / Upcoming / Past website nijei bhag kore.
 */
class EventPageController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $data = Cache::rememberForever(Event::CACHE_KEY, function () use ($request) {
            $events = Event::active()
                ->orderByDesc('start_at')
                ->limit(Event::PUBLIC_LIMIT)
                ->get();

            return [
                'items' => $events->map(function (Event $e) use ($request) {
                    return (new EventResource($e))->forWebsite()->resolve($request);
                })->values()->all(),
                'types' => Event::TYPES,
            ];
        });

        return response()
            ->json(['status' => true, 'data' => $data])
            ->header('Cache-Control', 'no-cache, must-revalidate');
    }
}
