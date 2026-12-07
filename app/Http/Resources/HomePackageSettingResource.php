<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HomePackageSettingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'label' => $this->label,
            'heading' => $this->heading,
            'highlight' => $this->highlight,
            'subtitle' => $this->subtitle,
            'note' => $this->note,
            'button_label' => $this->button_label,
            'button_link' => $this->button_link,
            'quote_link' => $this->quote_link,
            'updated_at' => optional($this->updated_at)->toIso8601String(),
        ];
    }
}
