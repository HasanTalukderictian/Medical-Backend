<?php

namespace App\Http\Resources;

use App\Models\FaqSetting;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FaqSettingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $out = [];
        foreach (FaqSetting::FIELDS as $key) {
            $out[$key] = $this->{$key};
        }
        $out['updated_at'] = $this->updated_at ? $this->updated_at->toIso8601String() : null;

        return $out;
    }
}
