<?php

namespace App\Http\Requests;

use App\Models\AccommodationBooking;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Validator;

/**
 * WEBSITE: POST /api/medical-accommodation/requests  (login lage na)
 * name, phone, city, stay_type, check_in, check_out, guests, notes
 * "company" = lukano field (bot dhorar jonno). Manush eta puron kore na.
 */
class StoreAccommodationBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $data = [];
        foreach (['name', 'phone', 'city', 'stay_type', 'notes', 'check_in', 'check_out'] as $key) {
            if ($this->has($key) && is_string($this->input($key))) {
                $v = trim($this->input($key));
                $data[$key] = $key === 'notes' ? $v : preg_replace('/\s+/u', ' ', $v);
            }
        }
        // camelCase o nei (website er form er naam)
        if (! $this->has('stay_type') && $this->has('stayType')) {
            $data['stay_type'] = trim((string) $this->input('stayType'));
        }
        if (! $this->has('check_in') && $this->has('checkIn')) {
            $data['check_in'] = trim((string) $this->input('checkIn'));
        }
        if (! $this->has('check_out') && $this->has('checkOut')) {
            $data['check_out'] = trim((string) $this->input('checkOut'));
        }
        $this->merge($data);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:80'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^\+?[0-9][0-9\s-]{6,24}$/'],
            'city' => ['required', 'string', 'max:100'],
            'stay_type' => ['nullable', 'string', 'max:60'],
            'check_in' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'check_out' => ['required', 'date_format:Y-m-d', 'after:check_in'],
            'guests' => ['nullable', 'integer', 'min:1', 'max:'.AccommodationBooking::MAX_GUESTS],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /** Ek bochhorer beshi thakar request na */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v) {
            if ($v->errors()->hasAny(['check_in', 'check_out'])) {
                return;
            }
            $in = Carbon::createFromFormat('Y-m-d', (string) $this->input('check_in'))->startOfDay();
            $out = Carbon::createFromFormat('Y-m-d', (string) $this->input('check_out'))->startOfDay();
            if ($in->diffInDays($out) > AccommodationBooking::MAX_NIGHTS) {
                $v->errors()->add('check_out', 'For stays longer than a year, please contact us directly.');
            }
        });
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Please enter your name',
            'name.max' => 'The name is too long',
            'phone.required' => 'Enter a valid phone number',
            'phone.regex' => 'Enter a valid phone number',
            'city.required' => 'Enter city or hospital',
            'check_in.required' => 'Pick a date',
            'check_in.date_format' => 'Pick a date',
            'check_in.after_or_equal' => 'Check-in cannot be in the past',
            'check_out.required' => 'Pick a date',
            'check_out.date_format' => 'Pick a date',
            'check_out.after' => 'Must be after check-in',
            'guests.max' => 'For more than '.AccommodationBooking::MAX_GUESTS.' guests, please contact us directly.',
            'notes.max' => 'Please keep the notes under 1000 characters.',
        ];
    }
}
