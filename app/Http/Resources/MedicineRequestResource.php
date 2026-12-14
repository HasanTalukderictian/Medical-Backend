<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** Admin er jonno (file er path dey na, shudhu naam + size) */
class MedicineRequestResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $files = [];
        foreach ((array) $this->prescriptions as $i => $f) {
            $files[] = [
                'index' => $i,
                'name' => $f['name'] ?? 'prescription',
                'size' => (int) ($f['size'] ?? 0),
                'type' => ($f['mime'] ?? '') === 'application/pdf' ? 'pdf' : 'image',
            ];
        }

        return [
            'id' => $this->id,
            'ref_code' => $this->ref_code,
            'name' => $this->name,
            'phone' => $this->phone,
            'email' => $this->email,
            'district' => $this->district,
            'doctor' => $this->doctor,
            'urgency' => $this->urgency,
            'medicines' => array_values((array) $this->medicines),
            'files' => $files,
            'notes' => $this->notes,
            'status' => $this->status,
            'admin_note' => $this->admin_note,
            'handled_by' => $this->handler ? $this->handler->name : null,
            'created_at' => $this->created_at ? $this->created_at->toIso8601String() : null,
            'updated_at' => $this->updated_at ? $this->updated_at->toIso8601String() : null,
        ];
    }
}
