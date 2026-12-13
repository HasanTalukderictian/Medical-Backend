<?php

namespace App\Http\Resources;

use App\Models\ConsultationSetting;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ConsultationSettingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $out = [];
        foreach (ConsultationSetting::FIELDS as $key) {
            $out[$key] = $this->{$key};
        }
        foreach (ConsultationSetting::LIST_FIELDS as $key) {
            $out[$key] = is_array($this->{$key}) ? array_values($this->{$key}) : [];
        }
        foreach (array_keys(ConsultationSetting::IMAGES) as $key) {
            $out[$key.'_url'] = ConsultationSetting::urlFor($this->{$key});
        }
        $out['updated_at'] = $this->updated_at ? $this->updated_at->toIso8601String() : null;

        return $out;
    }
}
