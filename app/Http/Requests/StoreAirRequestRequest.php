<?php

namespace App\Http\Requests;

use App\Models\AirAmbulanceRequest;
use App\Models\AirAmbulanceService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * WEBSITE: POST /api/air-ambulance/requests  (login lage na)
 * name, phone, from_location, to_location, service_id (khali = "Not sure"), urgency, notes
 * "aa_trap" = lukano field (bot dhorar jonno). Manush eta puron kore na.
 */
class StoreAirRequestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $data = [];
        foreach (['name', 'phone', 'from_location', 'to_location', 'urgency'] as $key) {
            if ($this->has($key) && is_string($this->input($key))) {
                $data[$key] = trim(preg_replace('/\s+/u', ' ', $this->input($key)));
            }
        }
        if ($this->has('notes') && is_string($this->input('notes'))) {
            $data['notes'] = trim($this->input('notes'));
        }
        if ($this->input('service_id') === '' || $this->input('service_id') === 'null') {
            $data['service_id'] = null;
        }
        if (! $this->filled('urgency')) {
            $data['urgency'] = 'emergency';
        }

        $this->merge($data);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:80'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^\+?[0-9][0-9\s-]{6,24}$/'],
            'from_location' => ['required', 'string', 'max:120'],
            'to_location' => ['required', 'string', 'max:120'],
            // Shudhu website e dekhano (active) service
            'service_id' => ['nullable', 'integer', Rule::exists((new AirAmbulanceService())->getTable(), 'id')->where('is_active', true)],
            'urgency' => ['required', Rule::in(AirAmbulanceRequest::URGENCIES)],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => "Please enter the patient's name",
            'name.max' => 'The name is too long',
            'phone.required' => 'Enter a valid phone number',
            'phone.regex' => 'Enter a valid phone number',
            'phone.max' => 'Enter a valid phone number',
            'from_location.required' => 'Enter pick-up city or hospital',
            'from_location.max' => 'Please keep it shorter',
            'to_location.required' => 'Enter destination city or hospital',
            'to_location.max' => 'Please keep it shorter',
            'service_id.integer' => 'Please choose a service from the list',
            'service_id.exists' => 'Please choose a service from the list',
            'urgency.required' => 'Please choose how urgent it is',
            'urgency.in' => 'Please choose how urgent it is',
            'notes.max' => 'Please keep it under 1000 characters',
        ];
    }
}
