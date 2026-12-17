<?php

namespace App\Http\Resources;

use App\Models\MedicalVisaSetting;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MedicalVisaSettingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $out = [];
        foreach (array_keys(MedicalVisaSetting::TEXT) as $key) {
            $out[$key] = $this->{$key};
        }
        foreach (array_keys(MedicalVisaSetting::LISTS) as $key) {
            $out[$key] = array_values((array) $this->{$key});
        }
        $out['hero_image'] = $this->imageUrl(); // null = website er nijer picture
        $out['updated_at'] = $this->updated_at ? $this->updated_at->toIso8601String() : null;

        return $out;
    }
}
