<?php

namespace App\Http\Requests;

use App\Models\PickDropBooking;
use App\Models\PickDropPage;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** POST /api/pick-drop/bookings  (website er "Book your ride" form) */
class StorePickDropBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $clean = [];
        foreach (['trip', 'name', 'phone', 'city', 'flight', 'date', 'time', 'place', 'vehicle'] as $k) {
            if (is_string($this->input($k))) {
                $clean[$k] = trim(preg_replace('/\s+/', ' ', $this->input($k)));
            }
        }
        if (isset($clean['flight'])) {
            $clean['flight'] = strtoupper($clean['flight']);
        }
        $this->merge($clean);
    }

    public function rules(): array
    {
        return [
            'trip' => ['required', Rule::in(PickDropBooking::TRIPS)],
            'name' => ['required', 'string', 'min:2', 'max:80'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^\+?[0-9\s\-()]{7,30}$/'],
            // City ar vehicle list admin er "Page content" theke ashe
            'city' => ['required', Rule::in(PickDropPage::cityValues())],
            // Flight, time, place ekhon form e nai (optional)
            'flight' => ['nullable', 'string', 'max:20', 'regex:/^[A-Z0-9\s\-]+$/'],
            'date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today', 'before:+1 year'],
            'time' => ['nullable', 'date_format:H:i'],
            'place' => ['nullable', 'string', 'max:160'],
            'passengers' => ['required', 'integer', 'min:1', 'max:'.PickDropBooking::MAX_PASSENGERS],
            'vehicle' => ['required', Rule::in(PickDropPage::vehicleValues())],
            'wheelchair' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'trip.in' => 'Please choose a trip type.',
            'name.required' => 'Please enter the patient name.',
            'phone.required' => 'Please enter a phone or WhatsApp number.',
            'phone.regex' => 'Please enter a valid phone number.',
            'city.required' => 'Please select a city.',
            'city.in' => 'Please select a city from the list.',
            'flight.regex' => 'Flight number can have only letters and numbers.',
            'date.required' => 'Please select a date.',
            'date.after_or_equal' => 'The date cannot be in the past.',
            'date.before' => 'Please choose a date within the next year.',
            'time.date_format' => 'Please select a valid time.',
            'passengers.max' => 'Maximum '.PickDropBooking::MAX_PASSENGERS.' passengers.',
            'vehicle.in' => 'Please select a vehicle from the list.',
        ];
    }
}
