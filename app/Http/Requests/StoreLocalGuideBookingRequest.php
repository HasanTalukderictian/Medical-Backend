<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLocalGuideBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'     => ['required', 'string', 'max:150'],
            'phone'    => ['required', 'string', 'max:40'],
            'city'     => ['nullable', 'string', 'max:120'],
            'language' => ['nullable', 'string', 'max:60'],
            'plan'     => ['nullable', 'string', 'max:60'],
            'date'     => ['nullable', 'date'],
            'days'     => ['nullable', 'string', 'max:20'],
            'hospital' => ['nullable', 'string', 'max:150'],
            'female'   => ['nullable', 'boolean'],
            'guide'    => ['nullable', 'string', 'max:120'],
            'notes'    => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'  => 'Patient name is required.',
            'phone.required' => 'Phone / WhatsApp is required.',
        ];
    }
}
