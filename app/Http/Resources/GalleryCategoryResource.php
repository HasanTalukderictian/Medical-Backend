<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GalleryCategoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'sort_order' => $this->sort_order,
            'is_active' => (bool) $this->is_active,
            // Admin e dekhay (withCount kora thakle)
            'photos_count' => $this->when(isset($this->photos_count), function () {
                return (int) $this->photos_count;
            }),
            'active_photos_count' => $this->when(isset($this->active_photos_count), function () {
                return (int) $this->active_photos_count;
            }),
        ];
    }
}
