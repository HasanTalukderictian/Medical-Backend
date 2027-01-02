<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTransportBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'trip'       => ['nullable', 'string', 'in:airport,hospital,discharge,other'],
            'patient'    => ['required', 'string', 'max:150'],
            'phone'      => ['required', 'string', 'max:40'],
            'city'       => ['nullable', 'string', 'max:120'],
            'hospital'   => ['nullable', 'string', 'max:150'],
            'pickup'     => ['required', 'string', 'max:200'],
            'drop'       => ['required', 'string', 'max:200'],
            'date'       => ['nullable', 'date'],
            'time'       => ['nullable', 'string', 'max:20'],
            'flight'     => ['nullable', 'string', 'max:40'],
            'mobility'   => ['nullable', 'string', 'in:walk,wheelchair,stretcher'],
            'vehicle'    => ['nullable', 'string', 'in:sedan,suv,van,ambulance'],
            'companions' => ['nullable', 'integer', 'min:0', 'max:20'],
            'notes'      => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'patient.required' => 'Patient name is required.',
            'phone.required'   => 'Phone / WhatsApp is required.',
            'pickup.required'  => 'Pick-up location is required.',
            'drop.required'    => 'Drop location is required.',
        ];
    }
}
