<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** Admin e ekta Package query */
class PackageQueryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'ref_code' => $this->ref_code,
            'name' => $this->name,
            'phone' => $this->phone,
            'package' => $this->package,
            'budget' => $this->budget,
            'message' => $this->message,
            'status' => $this->status,
            'admin_note' => $this->admin_note,
            'handled_by' => $this->handler ? $this->handler->name : null,
            'created_at' => $this->created_at ? $this->created_at->toIso8601String() : null,
            'updated_at' => $this->updated_at ? $this->updated_at->toIso8601String() : null,
        ];
    }
}
