<?php

namespace App\Http\Resources;

use App\Models\AirTicketSetting;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AirTicketSettingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $out = [];
        foreach (array_keys(AirTicketSetting::TEXT) as $key) {
            $out[$key] = $this->{$key};
        }
        foreach (array_keys(AirTicketSetting::LISTS) as $key) {
            $out[$key] = array_values((array) $this->{$key});
        }
        $groups = [];
        foreach ((array) $this->city_groups as $g) {
            $groups[] = [
                'country' => (string) ($g['country'] ?? ''),
                'cities' => array_values(array_map('strval', (array) ($g['cities'] ?? []))),
            ];
        }
        $out['city_groups'] = $groups;
        $out['default_from'] = $this->default_from;
        $out['max_travelers'] = (int) ($this->max_travelers ?: 6);
        $out['hero_image'] = $this->imageUrl(); // null = website er nijer picture
        $out['updated_at'] = $this->updated_at ? $this->updated_at->toIso8601String() : null;

        return $out;
    }
}
