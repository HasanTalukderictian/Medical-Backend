<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Validator;

/** PUT /api/admin/profile/password */
class PasswordUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'max:100', 'regex:/[a-zA-Z]/', 'regex:/\d/', 'confirmed', 'different:current_password'],
        ];
    }

    /** Current password mile kina */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v) {
            if ($v->errors()->has('current_password')) {
                return;
            }
            if (! Hash::check((string) $this->input('current_password'), (string) $this->user()->password)) {
                $v->errors()->add('current_password', 'The current password is wrong.');
            }
        });
    }

    public function messages(): array
    {
        return [
            'current_password.required' => 'Enter your current password.',
            'password.required' => 'Enter a new password.',
            'password.min' => 'Use at least 8 characters with letters and numbers.',
            'password.regex' => 'Use at least 8 characters with letters and numbers.',
            'password.confirmed' => 'The passwords do not match.',
            'password.different' => 'Choose a password different from the current one.',
        ];
    }
}
