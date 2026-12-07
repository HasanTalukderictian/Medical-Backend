<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/**
 * PUT /api/admin/offers/settings
 * Section er heading: label, heading, highlight, subtitle
 */
class UpdateOfferSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // route er 'permission:home' middleware check kore
    }

    protected function prepareForValidation(): void
    {
        $trim = fn ($v) => is_string($v) ? trim($v) : $v;

        $this->merge([
            'label' => $trim($this->input('label')),
            'heading' => $trim($this->input('heading')),
            'highlight' => $trim($this->input('highlight')),
            'subtitle' => $trim($this->input('subtitle')),
        ]);
    }

    public function rules(): array
    {
        return [
            'label' => ['nullable', 'string', 'max:60'],
            'heading' => ['required', 'string', 'max:80'],
            'highlight' => ['nullable', 'string', 'max:40'],
            'subtitle' => ['nullable', 'string', 'max:300'],
        ];
    }

    public function messages(): array
    {
        return [
            'heading.required' => 'Write the section heading.',
        ];
    }
}
