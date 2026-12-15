<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CareerSettingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'hero_eyebrow' => $this->hero_eyebrow,
            'hero_title' => $this->hero_title,
            'hero_text' => $this->hero_text,
            'cta_title' => $this->cta_title,
            'cta_text' => $this->cta_text,
            'hr_email' => $this->hr_email,
            'benefits' => array_values((array) $this->benefits),
            'updated_at' => $this->updated_at ? $this->updated_at->toIso8601String() : null,
        ];
    }
}
