<?php

namespace App\Http\Resources;

use App\Models\SisterSetting;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SisterSettingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $out = [];
        foreach (SisterSetting::FIELDS as $key) {
            $out[$key] = $this->{$key};
        }
        $out['updated_at'] = optional($this->updated_at)->toIso8601String();

        return $out;
    }
}
