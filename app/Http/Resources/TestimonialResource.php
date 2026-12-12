<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TestimonialResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'name' => $this->name,
            'location' => $this->location,
            'tag' => $this->tag,
            'rating' => (int) $this->rating,
            'text' => $this->text,
            'image_url' => $this->image_url,
            'sort_order' => $this->sort_order,
            'is_active' => (bool) $this->is_active,
            'updated_at' => optional($this->updated_at)->toIso8601String(),
        ];
    }
}
