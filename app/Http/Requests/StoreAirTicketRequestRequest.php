<?php

namespace App\Http\Requests;

use App\Models\AirTicketRequest;
use App\Models\AirTicketSetting;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * WEBSITE: POST /api/air-ticket/requests  (login lage na)
 * trip, from_city, to_city, depart_date, return_date, travelers, assist, name, phone
 * at_trap = bot dhorar lukano field (manush faka rakhe)
 */
class StoreAirTicketRequestRequest extends FormRequest
{
    /** Website er "From" shob shomoy ei city (AirTicket.jsx er FROM_CITY er shathe mil thakte hobe) */
    public const FROM_CITY = 'Dhaka';

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $data = [];
        foreach (['trip', 'from_city', 'to_city', 'depart_date', 'return_date', 'name', 'phone'] as $key) {
            if ($this->exists($key) && is_string($this->input($key))) {
                $data[$key] = trim(preg_replace('/\s+/u', ' ', $this->input($key)));
            }
        }
        // one way hole return date lage na
        if (($data['trip'] ?? $this->input('trip')) === 'oneway') {
            $data['return_date'] = null;
        }
        $this->merge($data);
    }

    public function rules(): array
    {
        $setting = AirTicketSetting::current();
        $cities = $setting->allCities();
        $city = ['required', 'string', 'max:60'];
        if (count($cities) > 0) {
            $city[] = Rule::in($cities);
        }
        $max = max(1, (int) $setting->max_travelers);

        return [
            'trip' => ['required', Rule::in(AirTicketRequest::TRIPS)],
            // From shob shomoy Dhaka (admin er city list e Dhaka na thakleo chole)
            'from_city' => ['required', 'string', Rule::in([self::FROM_CITY])],
            'to_city' => array_merge($city, ['different:from_city']),
            // "yesterday": user er phone er time zone alada holeo aj er date atkabe na
            'depart_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:yesterday', 'before:+2 years'],
            'return_date' => ['nullable', 'required_if:trip,round', 'date_format:Y-m-d', 'after_or_equal:depart_date', 'before:+3 years'],
            'travelers' => ['required', 'integer', 'min:1', 'max:'.$max],
            'assist' => ['sometimes', 'boolean'],
            'name' => ['required', 'string', 'min:2', 'max:80'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^[+\d][\d\s-]{6,}$/'],
        ];
    }

    public function messages(): array
    {
        return [
            'trip.required' => 'Choose round trip or one way.',
            'trip.in' => 'Choose round trip or one way.',
            'from_city.required' => 'Select departure city',
            'from_city.in' => 'Departure city must be '.self::FROM_CITY,
            'to_city.required' => 'Select destination',
            'to_city.in' => 'Select a city from the list',
            'to_city.different' => 'Destination must be different',
            'depart_date.required' => 'Pick a date',
            'depart_date.date_format' => 'Pick a date',
            'depart_date.after_or_equal' => 'The date cannot be in the past',
            'depart_date.before' => 'Pick a date within the next 2 years',
            'return_date.required_if' => 'Pick a date',
            'return_date.date_format' => 'Pick a date',
            'return_date.after_or_equal' => 'Must be after departure',
            'return_date.before' => 'Pick an earlier date',
            'travelers.required' => 'Choose the number of travelers',
            'travelers.min' => 'At least 1 traveler',
            'travelers.max' => 'Too many travelers. Please contact us for groups.',
            'name.required' => 'Enter your name',
            'name.min' => 'Enter your name',
            'name.max' => 'The name can be up to 80 characters',
            'phone.required' => 'Enter a valid phone number',
            'phone.regex' => 'Enter a valid phone number',
            'phone.max' => 'Enter a valid phone number',
        ];
    }
}
