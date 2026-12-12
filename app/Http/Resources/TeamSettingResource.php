<?php

namespace App\Http\Resources;

use App\Models\TeamSetting;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TeamSettingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $out = [];
        foreach (TeamSetting::FIELDS as $key) {
            $out[$key] = $this->{$key};
        }
        $out['updated_at'] = optional($this->updated_at)->toIso8601String();

        return $out;
    }
}
