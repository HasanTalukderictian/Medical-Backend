<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HomePackageResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'title' => $this->title,
            'icon' => $this->icon,
            'image_url' => $this->image_url,
            'items' => $this->items ?? [],
            'link' => $this->link,
            'is_popular' => (bool) $this->is_popular,
            'sort_order' => $this->sort_order,
            'estimated_cost' => $this->estimated_cost,
            'is_active' => (bool) $this->is_active,
            'updated_at' => optional($this->updated_at)->toIso8601String(),
        ];
    }
}
