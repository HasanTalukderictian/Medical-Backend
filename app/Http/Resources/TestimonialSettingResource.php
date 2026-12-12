<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TestimonialSettingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'label' => $this->label,
            'heading' => $this->heading,
            'highlight' => $this->highlight,
            'heading_end' => $this->heading_end,
            'subtitle' => $this->subtitle,
            'button_label' => $this->button_label,
            'button_link' => $this->button_link,
            'auto_seconds' => (int) $this->auto_seconds,
            'updated_at' => optional($this->updated_at)->toIso8601String(),
        ];
    }
}
