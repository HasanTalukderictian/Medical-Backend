<?php

namespace App\Http\Requests\Admin;

use App\Models\FaqSetting;
use Illuminate\Foundation\Http\FormRequest;

/**
 * PUT /api/admin/faq/settings
 * Je field pathabe shudhu oi gula bodlay. Khali lekha = website e oi jinish lukano.
 */
class UpdateFaqSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // route er 'permission:home' check kore
    }

    protected function prepareForValidation(): void
    {
        $data = [];
        foreach (FaqSetting::FIELDS as $key) {
            if ($this->exists($key) && is_string($this->input($key))) {
                $v = trim($this->input($key));
                $data[$key] = in_array($key, ['hero_text', 'cta_text'], true) ? $v : preg_replace('/\s+/u', ' ', $v);
            }
        }
        $this->merge($data);
    }

    public function rules(): array
    {
        $link = ['nullable', 'string', 'max:255', 'regex:'.FaqSetting::LINK_REGEX];

        return [
            'hero_badge' => ['nullable', 'string', 'max:40'],
            'hero_title' => ['sometimes', 'required', 'string', 'max:80'],
            'hero_highlight' => ['nullable', 'string', 'max:60'],
            'hero_text' => ['nullable', 'string', 'max:400'],

            'cta_title' => ['nullable', 'string', 'max:100'],
            'cta_text' => ['nullable', 'string', 'max:300'],
            'cta_btn_label' => ['nullable', 'string', 'max:30'],
            'cta_btn_link' => array_merge($link, ['required_with:cta_btn_label']),
            'cta_btn2_label' => ['nullable', 'string', 'max:30'],
            'cta_btn2_link' => array_merge($link, ['required_with:cta_btn2_label']),
        ];
    }

    public function messages(): array
    {
        $linkMsg = 'Use a page link like /contact, or a full link starting with https://';

        return [
            'hero_title.required' => 'Write the main heading of the page.',
            'cta_btn_link.required_with' => 'Add a link for this button, like /contact.',
            'cta_btn_link.regex' => $linkMsg,
            'cta_btn2_link.required_with' => 'Add a link for this button, like /services/doctor-appointment.',
            'cta_btn2_link.regex' => $linkMsg,
        ];
    }
}
