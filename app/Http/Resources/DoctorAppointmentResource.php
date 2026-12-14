<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DoctorAppointmentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'ref_code' => $this->ref_code,
            'type' => $this->type,
            'specialty' => $this->specialty,
            'country' => $this->country,
            'preferred_date' => $this->preferred_date ? $this->preferred_date->toDateString() : null,
            'name' => $this->name,
            'age' => $this->age,
            'phone' => $this->phone,
            'email' => $this->email,
            'notes' => $this->notes,
            'status' => $this->status,
            'admin_note' => $this->admin_note,
            'handled_by' => $this->handler ? $this->handler->name : null,
            'created_at' => $this->created_at ? $this->created_at->toIso8601String() : null,
            'updated_at' => $this->updated_at ? $this->updated_at->toIso8601String() : null,
        ];
    }
}
