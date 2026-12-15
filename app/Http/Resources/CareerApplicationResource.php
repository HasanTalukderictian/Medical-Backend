<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CareerApplicationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'ref_code' => $this->ref_code,
            'job_id' => $this->career_job_id,
            'job_title' => $this->job_title,              // null = general CV
            'full_name' => $this->full_name,
            'email' => $this->email,
            'phone' => $this->phone,
            'experience' => $this->experience,
            'current_company' => $this->current_company,
            'designation' => $this->designation,
            'notice_period' => $this->notice_period,
            'cover_letter' => $this->cover_letter,
            'cv_name' => $this->cv_name,
            'cv_size' => $this->cv_size,
            'status' => $this->status,
            'admin_note' => $this->admin_note,
            'handled_by' => $this->handler ? $this->handler->name : null,
            'created_at' => $this->created_at ? $this->created_at->toIso8601String() : null,
            'updated_at' => $this->updated_at ? $this->updated_at->toIso8601String() : null,
        ];
    }
}
