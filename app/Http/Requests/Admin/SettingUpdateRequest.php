<?php

namespace App\Http\Requests\Admin;

use App\Models\SiteSetting;
use Illuminate\Foundation\Http\FormRequest;

/** PUT /api/admin/settings */
class SettingUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // route er 'permission:settings' check kore
    }

    protected function prepareForValidation(): void
    {
        $clean = [];
        foreach (SiteSetting::TEXT_KEYS as $k) {
            if ($this->exists($k)) {
                $clean[$k] = trim(str_replace("\r", '', (string) $this->input($k)));
            }
        }
        $this->merge($clean);
    }

    public function rules(): array
    {
        $url = ['nullable', 'string', 'max:300', 'url:http,https'];
        $tel = ['nullable', 'string', 'max:20', 'regex:/^\+?[\d\s-]{7,20}$/'];

        return [
            'site_name' => ['sometimes', 'required', 'string', 'max:100'],
            'tagline' => ['nullable', 'string', 'max:150'],
            'footer_text' => ['nullable', 'string', 'max:300'],
            'hotline' => $tel,
            'whatsapp' => $tel,
            'email' => ['nullable', 'email', 'max:150'],
            'office_hours' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:300'],
            'map_url' => ['nullable', 'string', 'max:500', 'url:http,https'],
            'facebook_url' => $url,
            'instagram_url' => $url,
            'youtube_url' => $url,
            'linkedin_url' => $url,
            'x_url' => $url,
            'tiktok_url' => $url,
            'notify_email' => ['nullable', 'string', 'max:150', function ($attr, $value, $fail) {
                foreach (array_filter(array_map('trim', explode(',', (string) $value))) as $mail) {
                    if (! filter_var($mail, FILTER_VALIDATE_EMAIL)) {
                        $fail('Enter a valid email address.');

                        return;
                    }
                }
            }],
            'notify_new_query' => ['nullable', 'boolean'],
            'notify_medicine_request' => ['nullable', 'boolean'],
            'notify_urgent_only' => ['nullable', 'boolean'],
            'logo' => ['nullable', 'file', 'mimes:png,jpg,jpeg,webp,svg', 'max:2048'],
            'favicon' => ['nullable', 'file', 'mimes:png,jpg,jpeg,webp,svg,ico', 'max:2048'],
            'remove_logo' => ['nullable', 'boolean'],
            'remove_favicon' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'site_name.required' => 'Enter the website name.',
            '*.max' => 'This is too long.',
            '*.url' => 'Enter a full link starting with https://',
            '*.regex' => 'Enter a valid phone number.',
            'email.email' => 'Enter a valid email address.',
            'logo.mimes' => 'Choose a PNG, JPG, WEBP or SVG image.',
            'favicon.mimes' => 'Choose a PNG, JPG, WEBP, SVG or ICO image.',
            'logo.max' => 'The image can be up to 2 MB.',
            'favicon.max' => 'The image can be up to 2 MB.',
        ];
    }
}
