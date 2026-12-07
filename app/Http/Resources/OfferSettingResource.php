<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OfferSettingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'label' => $this->label,
            'heading' => $this->heading,
            'highlight' => $this->highlight,
            'subtitle' => $this->subtitle,
            'updated_at' => optional($this->updated_at)->toIso8601String(),
        ];
    }
}
