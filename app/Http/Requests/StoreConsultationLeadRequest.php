<?php

namespace App\Http\Requests;

use App\Models\ConsultationSetting;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

/**
 * WEBSITE: POST /api/medical-consultation/requests  (login lage na)
 * name, phone, specialty
 * "mc_trap" = lukano field (bot dhorar jonno). Manush eta puron kore na.
 */
class StoreConsultationLeadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $data = [];
        foreach (['name', 'phone', 'specialty'] as $key) {
            if ($this->has($key) && is_string($this->input($key))) {
                $data[$key] = trim(preg_replace('/\s+/u', ' ', $this->input($key)));
            }
        }
        // "dental" ashle list er asol naam "Dental" hisebe save hoy
        if (isset($data['specialty']) && $data['specialty'] !== '') {
            $list = ConsultationSetting::current()->specialties;
            foreach (is_array($list) ? $list : [] as $item) {
                if (mb_strtolower((string) $item) === mb_strtolower($data['specialty'])) {
                    $data['specialty'] = (string) $item;
                    break;
                }
            }
        }
        $this->merge($data);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:80'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^\+?[0-9][0-9\s-]{6,24}$/'],
            'specialty' => ['required', 'string', 'max:60'],
        ];
    }

    /** Specialty admin er list theke-i hote hobe (list khali thakle jekono lekha) */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v) {
            if ($v->errors()->has('specialty')) {
                return;
            }
            $list = ConsultationSetting::current()->specialties;
            if (! is_array($list) || ! count($list)) {
                return;
            }
            $wanted = mb_strtolower((string) $this->input('specialty'));
            foreach ($list as $item) {
                if (mb_strtolower((string) $item) === $wanted) {
                    return;
                }
            }
            $v->errors()->add('specialty', 'Please select a specialty');
        });
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Please enter your name',
            'name.max' => 'The name is too long',
            'phone.required' => 'Enter a valid phone number',
            'phone.regex' => 'Enter a valid phone number',
            'phone.max' => 'Enter a valid phone number',
            'specialty.required' => 'Please select a specialty',
            'specialty.max' => 'Please select a specialty',
        ];
    }
}
