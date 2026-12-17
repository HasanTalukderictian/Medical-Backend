<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** Admin e ekta flight request */
class AirTicketRequestResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'trip' => $this->trip,
            'from_city' => $this->from_city,
            'to_city' => $this->to_city,
            'depart_date' => $this->depart_date ? $this->depart_date->format('Y-m-d') : null,
            'return_date' => $this->return_date ? $this->return_date->format('Y-m-d') : null,
            'travelers' => (int) $this->travelers,
            'assist' => (bool) $this->assist,
            'name' => $this->name,
            'phone' => $this->phone,
            'status' => $this->status,
            'admin_note' => $this->admin_note,
            'created_at' => $this->created_at ? $this->created_at->toIso8601String() : null,
            'updated_at' => $this->updated_at ? $this->updated_at->toIso8601String() : null,
        ];
    }
}
