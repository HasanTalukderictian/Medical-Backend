<?php

namespace App\Http\Requests;

use App\Models\AppointmentSetting;
use App\Models\DoctorAppointment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/**
 * WEBSITE: POST /api/doctor-appointment/requests  (login lage na)
 * type, specialty, country (in-person hole), preferred_date (YYYY-MM-DD), name, age, phone, email, notes
 * "da_trap" = lukano field (bot dhorar jonno). Manush eta puron kore na.
 */
class StoreDoctorAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $data = [];
        foreach (['type', 'specialty', 'country', 'preferred_date', 'name', 'phone', 'email'] as $key) {
            if ($this->has($key) && is_string($this->input($key))) {
                $data[$key] = trim(preg_replace('/\s+/u', ' ', $this->input($key)));
            }
        }
        if ($this->has('notes') && is_string($this->input('notes'))) {
            $data['notes'] = trim($this->input('notes'));
        }

        // "dental" ashle list er asol naam "Dental" hisebe save hoy
        $setting = AppointmentSetting::current();
        foreach (['specialty' => $setting->specialties, 'country' => $setting->countries] as $key => $list) {
            if (empty($data[$key])) {
                continue;
            }
            foreach (is_array($list) ? $list : [] as $item) {
                if (mb_strtolower((string) $item) === mb_strtolower($data[$key])) {
                    $data[$key] = (string) $item;
                    break;
                }
            }
        }
        // Online hole desh lage na
        if (($data['type'] ?? $this->input('type')) === 'online') {
            $data['country'] = null;
        }

        $this->merge($data);
    }

    public function rules(): array
    {
        $setting = AppointmentSetting::current();
        $types = $setting->online_enabled ? DoctorAppointment::TYPES : ['in-person'];
        // +1 din chhar: website er timezone ar server er timezone alada hote pare
        $lastDay = now()->addDays($setting->booking_days + 1)->toDateString();

        return [
            'type' => ['required', Rule::in($types)],
            'specialty' => ['required', 'string', 'max:60'],
            'country' => ['nullable', 'required_if:type,in-person', 'string', 'max:60'],
            'preferred_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today', 'before_or_equal:'.$lastDay],
            'name' => ['required', 'string', 'max:80'],
            'age' => ['nullable', 'integer', 'min:0', 'max:120'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^\+?[0-9][0-9\s-]{6,24}$/'],
            'email' => ['nullable', 'email', 'max:120'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /** Specialty ar desh admin er list theke-i hote hobe */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v) {
            $setting = AppointmentSetting::current();
            $checks = [
                'specialty' => [$setting->specialties, 'Please select a specialty'],
                'country' => [$setting->countries, 'Please select a preferred country'],
            ];
            foreach ($checks as $key => $check) {
                $value = $this->input($key);
                if ($v->errors()->has($key) || $value === null || $value === '') {
                    continue;
                }
                $list = $check[0];
                if (! is_array($list) || ! count($list)) {
                    continue;
                }
                $found = false;
                foreach ($list as $item) {
                    if (mb_strtolower((string) $item) === mb_strtolower((string) $value)) {
                        $found = true;
                        break;
                    }
                }
                if (! $found) {
                    $v->errors()->add($key, $check[1]);
                }
            }
        });
    }

    public function messages(): array
    {
        return [
            'type.required' => 'Please choose the kind of appointment',
            'type.in' => 'Please choose the kind of appointment',
            'specialty.required' => 'Please select a specialty',
            'country.required_if' => 'Please select a preferred country',
            'preferred_date.required' => 'Please pick a date',
            'preferred_date.date_format' => 'Please pick a date',
            'preferred_date.after_or_equal' => 'Please pick a date from the list',
            'preferred_date.before_or_equal' => 'Please pick a date from the list',
            'name.required' => 'Please enter your name',
            'name.max' => 'The name is too long',
            'age.integer' => 'Enter a valid age',
            'age.min' => 'Enter a valid age',
            'age.max' => 'Enter a valid age',
            'phone.required' => 'Enter a valid phone number',
            'phone.regex' => 'Enter a valid phone number',
            'phone.max' => 'Enter a valid phone number',
            'email.email' => 'Enter a valid email',
            'email.max' => 'Enter a valid email',
            'notes.max' => 'Please keep it under 1000 characters',
        ];
    }
}
