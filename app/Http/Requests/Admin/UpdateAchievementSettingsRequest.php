<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/**
 * PUT /api/admin/achievements/settings
 * eyebrow, heading
 */
class UpdateAchievementSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // route er 'permission:home' middleware check kore
    }

    protected function prepareForValidation(): void
    {
        $data = [];
        foreach (['eyebrow', 'heading'] as $key) {
            $v = $this->input($key);
            $data[$key] = is_string($v) ? trim($v) : $v;
        }
        $this->merge($data);
    }

    public function rules(): array
    {
        return [
            'eyebrow' => ['nullable', 'string', 'max:60'],
            'heading' => ['required', 'string', 'max:80'],
        ];
    }

    public function messages(): array
    {
        return [
            'heading.required' => 'Write the section heading.',
        ];
    }
}
