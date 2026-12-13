<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AccommodationBookingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'phone' => $this->phone,
            'city' => $this->city,
            'stay_type' => $this->stay_type,
            'check_in' => $this->check_in ? $this->check_in->format('Y-m-d') : null,
            'check_out' => $this->check_out ? $this->check_out->format('Y-m-d') : null,
            'nights' => $this->nights(),
            'guests' => $this->guests,
            'notes' => $this->notes,
            'status' => $this->status,
            'admin_note' => $this->admin_note,
            'handled_by' => $this->handler ? $this->handler->name : null,
            'created_at' => $this->created_at ? $this->created_at->toIso8601String() : null,
            'updated_at' => $this->updated_at ? $this->updated_at->toIso8601String() : null,
        ];
    }
}
