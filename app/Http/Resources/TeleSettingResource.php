<?php

namespace App\Http\Resources;

use App\Models\TeleSetting;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TeleSettingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $out = [];
        foreach (TeleSetting::FIELDS as $key) {
            $out[$key] = $this->{$key};
        }
        foreach (TeleSetting::LIST_FIELDS as $key) {
            $out[$key] = is_array($this->{$key}) ? array_values($this->{$key}) : [];
        }
        foreach (array_keys(TeleSetting::IMAGES) as $key) {
            $out[$key.'_url'] = TeleSetting::urlFor($this->{$key});
        }
        $out['updated_at'] = $this->updated_at ? $this->updated_at->toIso8601String() : null;

        return $out;
    }
}
