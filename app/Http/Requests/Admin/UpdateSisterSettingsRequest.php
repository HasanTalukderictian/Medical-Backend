<?php

namespace App\Http\Requests\Admin;

use App\Models\SisterSetting;
use Illuminate\Foundation\Http\FormRequest;

/**
 * PUT /api/admin/sister-concerns/settings
 * Lekha (SisterSetting::FIELDS). Je field pathabe shudhu oi gula bodlay.
 */
class UpdateSisterSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // route er 'permission:company' check kore
    }

    protected function prepareForValidation(): void
    {
        $data = [];
        foreach (SisterSetting::FIELDS as $key) {
            if ($this->exists($key)) {
                $v = $this->input($key);
                $data[$key] = is_string($v) ? trim($v) : $v;
            }
        }
        $this->merge($data);
    }

    public function rules(): array
    {
        $link = ['nullable', 'string', 'max:255', 'regex:'.SisterSetting::LINK_REGEX];

        return [
            'hero_badge' => ['nullable', 'string', 'max:40'],
            'hero_title' => ['sometimes', 'required', 'string', 'max:80'],
            'hero_highlight' => ['nullable', 'string', 'max:60'],
            'hero_title_end' => ['nullable', 'string', 'max:80'],
            'hero_text' => ['nullable', 'string', 'max:400'],
            'hero_btn1_label' => ['nullable', 'string', 'max:30'],
            'hero_btn1_link' => array_merge($link, ['required_with:hero_btn1_label']),
            'hero_btn2_label' => ['nullable', 'string', 'max:30'],
            'hero_btn2_link' => array_merge($link, ['required_with:hero_btn2_label']),

            'companies_label' => ['nullable', 'string', 'max:40'],
            'companies_title' => ['nullable', 'string', 'max:100'],
            'companies_text' => ['nullable', 'string', 'max:300'],

            'journey_label' => ['nullable', 'string', 'max:40'],
            'journey_title' => ['nullable', 'string', 'max:100'],
            'journey_text' => ['nullable', 'string', 'max:300'],

            'values_label' => ['nullable', 'string', 'max:40'],
            'values_title' => ['nullable', 'string', 'max:100'],
            'values_text' => ['nullable', 'string', 'max:400'],
        ];
    }

    public function messages(): array
    {
        $out = [
            'hero_title.required' => 'Write the main heading of the page.',
        ];
        foreach (['hero_btn1', 'hero_btn2'] as $b) {
            $out[$b.'_link.required_with'] = 'Add a link for this button, like /contact.';
            $out[$b.'_link.regex'] = 'Use a page link like /contact, a part of this page like #sc-companies, or a full link starting with https://';
        }

        return $out;
    }
}
