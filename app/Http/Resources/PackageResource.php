<?php

namespace App\Http\Resources;

use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** Ekta package (admin + website duto jaygay) */
class PackageResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'title' => $this->title,
            'icon' => $this->icon,
            'category' => $this->category,
            'category_label' => Package::categoryLabel($this->category),
            'color' => $this->color,
            'cost_min' => (int) $this->cost_min,
            'cost_max' => (int) $this->cost_max,
            'cost_text' => $this->costText(),
            'image_url' => $this->imageUrl(),
            'sort' => (int) $this->sort,
            'is_active' => (bool) $this->is_active,
            'created_at' => $this->created_at ? $this->created_at->toIso8601String() : null,
            'updated_at' => $this->updated_at ? $this->updated_at->toIso8601String() : null,
        ];
    }
}
