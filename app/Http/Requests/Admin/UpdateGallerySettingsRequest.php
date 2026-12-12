<?php

namespace App\Http\Requests\Admin;

use App\Models\GallerySetting;
use Illuminate\Foundation\Http\FormRequest;

/**
 * PUT /api/admin/gallery/settings
 * Lekha (GallerySetting::FIELDS). Je field pathabe shudhu oi gula bodlay.
 */
class UpdateGallerySettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // route er 'permission:media' check kore
    }

    protected function prepareForValidation(): void
    {
        $data = [];
        foreach (GallerySetting::FIELDS as $key) {
            if ($this->exists($key)) {
                $v = $this->input($key);
                $data[$key] = is_string($v) ? trim($v) : $v;
            }
        }
        $this->merge($data);
    }

    public function rules(): array
    {
        return [
            'hero_badge' => ['nullable', 'string', 'max:40'],
            'hero_title' => ['sometimes', 'required', 'string', 'max:80'],
            'hero_highlight' => ['nullable', 'string', 'max:60'],
            'hero_text' => ['nullable', 'string', 'max:300'],
            'cta_title' => ['nullable', 'string', 'max:100'],
            'cta_text' => ['nullable', 'string', 'max:300'],
            'cta_btn_label' => ['nullable', 'string', 'max:30'],
            'cta_btn_link' => ['nullable', 'string', 'max:255', 'regex:'.GallerySetting::LINK_REGEX, 'required_with:cta_btn_label'],
        ];
    }

    public function messages(): array
    {
        return [
            'hero_title.required' => 'Write the main heading of the page.',
            'cta_btn_link.required_with' => 'Add a link for this button, like /contact.',
            'cta_btn_link.regex' => 'Use a page link like /contact, or a full link starting with https://',
        ];
    }
}
