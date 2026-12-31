<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTreatmentPlanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // IMPORTANT: true na hole 403 dibe
    }

    public function rules(): array
    {
        return [
            'needs'        => 'required|string|max:255',
            'country'      => 'nullable|string|max:120',
            'hospital'     => 'nullable|string|max:191',
            'doctor'       => 'nullable|string|max:191',
            'est_min'      => 'nullable|numeric',
            'est_max'      => 'nullable|numeric',
            'patient_name' => 'required|string|max:120',
            'phone'        => 'required|string|max:30',
            'email'        => 'nullable|email|max:120',
            'age'          => 'nullable|integer|min:0|max:120',
            'travel'       => 'nullable|string|max:60',
            'contact_by'   => 'nullable|string|max:20',
            'message'      => 'nullable|string|max:3000',
            'reports'      => 'nullable|array|max:5',
            'reports.*'    => 'file|max:10240|mimes:pdf,jpg,jpeg,png,doc,docx',
        ];
    }
}
