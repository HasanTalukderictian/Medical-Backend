<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CareerJobResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'department' => $this->department,
            'location' => $this->location,
            'type' => $this->type,
            'experience' => $this->experience,
            'salary' => $this->salary,
            'vacancy' => $this->vacancy,
            'start_time' => $this->start_time,
            'end_time' => $this->end_time,
            'deadline' => $this->deadline ? $this->deadline->format('Y-m-d') : null,       // form er jonno
            'deadline_label' => $this->deadline ? $this->deadline->format('M j, Y') : null, // "Dec 31, 2026"
            'posted' => $this->created_at ? $this->created_at->format('M j, Y') : null,
            'summary' => $this->summary,
            'overview' => $this->overview,
            'responsibilities' => array_values((array) $this->responsibilities),
            'requirements' => array_values((array) $this->requirements),
            'benefits' => array_values((array) $this->benefits),
            'is_urgent' => (bool) $this->is_urgent,
            'is_active' => (bool) $this->is_active,
            'sort_order' => $this->sort_order,
            'applications_count' => $this->when(isset($this->applications_count), function () {
                return (int) $this->applications_count;
            }),
        ];
    }
}
