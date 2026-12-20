<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** Admin e ekta Pick & Drop booking */
class PickDropBookingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'ref_code' => $this->ref_code,
            'trip' => $this->trip,
            'name' => $this->name,
            'phone' => $this->phone,
            'city' => $this->city,
            'flight' => $this->flight,
            'travel_date' => $this->travel_date ? $this->travel_date->format('Y-m-d') : null,
            'travel_time' => $this->travel_time,
            'place' => $this->place,
            'passengers' => (int) $this->passengers,
            'vehicle' => $this->vehicle,
            'wheelchair' => (bool) $this->wheelchair,
            'status' => $this->status,
            'driver_name' => $this->driver_name,
            'driver_phone' => $this->driver_phone,
            'fare' => $this->fare !== null ? (float) $this->fare : null,
            'admin_note' => $this->admin_note,
            'handled_by' => $this->handler ? $this->handler->name : null,
            'created_at' => $this->created_at ? $this->created_at->toIso8601String() : null,
            'updated_at' => $this->updated_at ? $this->updated_at->toIso8601String() : null,
        ];
    }
}
