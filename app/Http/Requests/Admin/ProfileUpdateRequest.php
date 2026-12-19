<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** PUT /api/admin/profile */
class ProfileUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // login kora user nijer profile
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => trim((string) $this->input('name')),
            'email' => strtolower(trim((string) $this->input('email'))),
            'phone' => trim((string) $this->input('phone')),
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($this->user()->id)],
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^\+?[\d\s-]{7,20}$/'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_photo' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Enter your name.',
            'name.max' => 'The name can be up to 100 characters.',
            'email.required' => 'Enter your email.',
            'email.email' => 'Enter a valid email address.',
            'email.unique' => 'Another account already uses this email.',
            'phone.regex' => 'Enter a valid phone number.',
            'photo.image' => 'Choose a JPG, PNG or WEBP image.',
            'photo.mimes' => 'Choose a JPG, PNG or WEBP image.',
            'photo.max' => 'The photo can be up to 2 MB.',
        ];
    }
}
