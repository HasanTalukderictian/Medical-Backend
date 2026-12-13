<?php

namespace App\Http\Resources;

use App\Models\AccommodationSetting;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AccommodationSettingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $out = [];
        foreach (AccommodationSetting::FIELDS as $key) {
            $out[$key] = $this->{$key};
        }
        $out['hero_points'] = is_array($this->hero_points) ? array_values($this->hero_points) : [];
        $out['steps'] = is_array($this->steps) ? array_values($this->steps) : [];
        $out['cities'] = is_array($this->cities) ? array_values($this->cities) : [];
        $out['hero_image_url'] = AccommodationSetting::urlFor($this->hero_image);
        $out['updated_at'] = $this->updated_at ? $this->updated_at->toIso8601String() : null;

        return $out;
    }
}
