<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateAirTicketSettingsRequest;
use App\Http\Resources\AirTicketItemResource;
use App\Http\Resources\AirTicketSettingResource;
use App\Models\AirTicketRequest;
use App\Models\AirTicketRoute;
use App\Models\AirTicketSetting;
use App\Models\AirTicketStep;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

/**
 * ADMIN > AIR TICKET
 * GET /api/admin/air-ticket            -> lekha + shob route/step (off gula o) + limits + request er hishab
 * PUT /api/admin/air-ticket/settings   -> lekha + list + city list + hero picture
 */
class AirTicketController extends Controller
{
    public function index(): JsonResponse
    {
        $lists = AirTicketSetting::LISTS;

        return response()->json([
            'status' => true,
            'data' => [
                'settings' => new AirTicketSettingResource(AirTicketSetting::current()),
                'routes' => AirTicketItemResource::collection(AirTicketRoute::ordered()->get()),
                'steps' => AirTicketItemResource::collection(AirTicketStep::ordered()->get()),
                'counts' => self::counts(),
                'limits' => [
                    'routes' => AirTicketRoute::MAX_ITEMS,
                    'steps' => AirTicketStep::MAX_ITEMS,
                    'hero_points' => ['max' => $lists['hero_points'][0], 'length' => $lists['hero_points'][1]],
                    'countries' => AirTicketSetting::CITY_COUNTRIES,
                    'cities' => AirTicketSetting::CITIES_PER_COUNTRY,
                    'city_length' => AirTicketSetting::CITY_LENGTH,
                    'travelers' => AirTicketSetting::TRAVELERS_LIMIT,
                    'image_kb' => AirTicketSetting::IMAGE_MAX_KB,
                    'statuses' => AirTicketRequest::STATUSES,
                ],
            ],
        ]);
    }

    public function updateSettings(UpdateAirTicketSettingsRequest $request): JsonResponse
    {
        $data = $request->validated();
        $setting = AirTicketSetting::current();

        $values = [];
        foreach (array_merge(array_keys(AirTicketSetting::TEXT), ['default_from']) as $key) {
            if (array_key_exists($key, $data)) {
                $values[$key] = $data[$key] === '' ? null : $data[$key];
            }
        }
        foreach (array_keys(AirTicketSetting::LISTS) as $key) {
            if (array_key_exists($key, $data)) {
                $values[$key] = array_values($data[$key]);
            }
        }
        if (array_key_exists('city_groups', $data)) {
            $values['city_groups'] = array_values($data['city_groups']);
        }
        if (array_key_exists('max_travelers', $data)) {
            $values['max_travelers'] = (int) $data['max_travelers'];
        }

        // Notun picture: ager ta muche notun ta rakhi. remove_hero_image=1: website er nijer picture.
        $disk = Storage::disk('public');
        if ($request->hasFile('hero_image')) {
            $old = $setting->hero_image;
            $values['hero_image'] = $request->file('hero_image')->store(AirTicketSetting::IMAGE_DIR, 'public');
            if ($old) {
                $disk->delete($old);
            }
        } elseif ($request->boolean('remove_hero_image') && $setting->hero_image) {
            $disk->delete($setting->hero_image);
            $values['hero_image'] = null;
        }

        $values['updated_by'] = $request->user()->id;
        $setting->fill($values)->save();

        return response()->json([
            'status' => true,
            'message' => 'Air Ticket page saved successfully',
            'data' => new AirTicketSettingResource($setting->fresh()),
        ]);
    }

    /** Status onujayi koyta request (all shoho) */
    public static function counts(): array
    {
        $rows = AirTicketRequest::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $out = ['all' => 0];
        foreach (AirTicketRequest::STATUSES as $status) {
            $out[$status] = (int) ($rows[$status] ?? 0);
            $out['all'] += $out[$status];
        }

        return $out;
    }
}
