<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreInterpreterBookingRequest extends FormRequest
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
            'from'     => ['nullable', 'string', 'max:60'],
            'to'       => ['nullable', 'string', 'max:60'],
            'mode'     => ['nullable', 'string', 'in:person,video,phone'],
            'city'     => ['nullable', 'string', 'max:120'],
            'hospital' => ['nullable', 'string', 'max:150'],
            'date'     => ['nullable', 'date'],
            'duration' => ['nullable', 'string', 'max:60'],
            'female'   => ['nullable', 'boolean'],
            'notes'    => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'  => "Patient name is required.",
            'phone.required' => 'Phone / WhatsApp is required.',
        ];
    }
}
