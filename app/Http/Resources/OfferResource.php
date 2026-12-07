<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OfferResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'title' => $this->title,
            'icon' => $this->icon,
            'image_url' => $this->image_url,
            'link' => $this->link,
            'text' => $this->text,
            'sort_order' => $this->sort_order,
            'is_active' => (bool) $this->is_active,
            'updated_at' => optional($this->updated_at)->toIso8601String(),
        ];
    }
}
