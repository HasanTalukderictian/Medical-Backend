<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TeamMemberResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $dept = $this->relationLoaded('department') ? $this->department : null;

        return [
            'id' => $this->id,
            'type' => $this->type,
            'slug' => $this->slug,
            'name' => $this->name,
            'role' => $this->role,
            'department_id' => $this->department_id,
            'department' => $dept ? ['id' => $dept->id, 'slug' => $dept->slug, 'name' => $dept->name, 'is_active' => (bool) $dept->is_active] : null,
            'city' => $this->city,
            'bio' => $this->bio,
            'quote' => $this->quote,
            'languages' => $this->languages ?: [],
            'email' => $this->email,
            'linkedin' => $this->linkedin,
            'photo_url' => $this->photo_url,
            'sort_order' => $this->sort_order,
            'is_active' => (bool) $this->is_active,
            'updated_at' => optional($this->updated_at)->toIso8601String(),
        ];
    }
}
