<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** WEBSITE: Package query (enquiry) form */
class StorePackageQueryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // public form — obosshoi true
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^[+\d][\d\s-]{6,}$/'],
            'package' => ['nullable', 'string', 'max:150'],
            'budget' => ['nullable', 'string', 'max:60'],
            'message' => ['nullable', 'string', 'max:2000'],
            // honeypot (bot trap) — manush faka rakhbe
            'pd_trap' => ['nullable', 'size:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Please enter patient name.',
            'phone.required' => 'Please enter a phone number.',
            'phone.regex' => 'Please enter a valid phone number.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => trim((string) $this->input('name')),
            'phone' => trim((string) $this->input('phone')),
            'package' => trim((string) $this->input('package')),
            'budget' => trim((string) $this->input('budget')),
            'message' => trim((string) $this->input('message')),
        ]);
    }
}
