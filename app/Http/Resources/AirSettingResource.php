<?php

namespace App\Http\Resources;

use App\Models\AirAmbulanceSetting;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AirSettingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $out = [];
        foreach (AirAmbulanceSetting::FIELDS as $key) {
            $out[$key] = $this->{$key};
        }
        $out['hotline_link'] = AirAmbulanceSetting::telLink($this->hotline);
        foreach (AirAmbulanceSetting::LIST_FIELDS as $key) {
            $out[$key] = is_array($this->{$key}) ? array_values($this->{$key}) : [];
        }
        foreach (array_keys(AirAmbulanceSetting::IMAGES) as $key) {
            $out[$key.'_url'] = AirAmbulanceSetting::urlFor($this->{$key});
        }
        $out['updated_at'] = $this->updated_at ? $this->updated_at->toIso8601String() : null;

        return $out;
    }
}
