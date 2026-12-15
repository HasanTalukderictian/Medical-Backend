<?php

namespace App\Http\Requests\Admin;

use App\Models\ContactSetting;
use Illuminate\Foundation\Http\FormRequest;

/**
 * PUT /api/admin/contact-page/settings
 * - Lekha: ContactSetting::FIELDS. Je field pathabe shudhu oi gula bodlay.
 * - List (hours, services): array ba JSON lekha
 */
class UpdateContactSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // route er 'permission:contact_page' check kore
    }

    protected function prepareForValidation(): void
    {
        $data = [];
        foreach (ContactSetting::FIELDS as $key) {
            if ($this->exists($key)) {
                $v = $this->input($key);
                $data[$key] = is_string($v) ? trim($v) : $v;
            }
        }

        foreach (array_keys(ContactSetting::LISTS) as $key) {
            if (! $this->exists($key)) {
                continue;
            }
            $v = $this->input($key);
            if ($v === null || $v === '') {
                $v = [];
            } elseif (is_string($v)) {
                $decoded = json_decode($v, true);
                $v = is_array($decoded) ? $decoded : $v; // bhul JSON hole "array" rule error dibe
            }
            if (is_array($v)) {
                $clean = [];
                foreach ($v as $item) {
                    if (! is_scalar($item)) {
                        $clean[] = $item;
                        continue;
                    }
                    $item = trim(preg_replace('/\s+/u', ' ', (string) $item));
                    if ($item !== '') {
                        $clean[] = $item;
                    }
                }
                $v = $clean;
            }
            $data[$key] = $v;
        }

        $this->merge($data);
    }

    public function rules(): array
    {
        $phone = ['string', 'max:30', 'regex:'.ContactSetting::PHONE_REGEX];

        $rules = [
            'phone' => array_merge(['sometimes', 'required'], $phone),
            'whatsapp' => array_merge(['nullable'], $phone),
            'email' => ['sometimes', 'required', 'email', 'max:120'],
            'address' => ['nullable', 'string', 'max:250'],

            'hero_badge' => ['nullable', 'string', 'max:40'],
            'hero_title' => ['sometimes', 'required', 'string', 'max:100'],
            'hero_highlight' => ['nullable', 'string', 'max:80'],
            'hero_text' => ['nullable', 'string', 'max:400'],

            'info_title' => ['nullable', 'string', 'max:80'],
            'info_text' => ['nullable', 'string', 'max:250'],
            'wa_label' => ['nullable', 'string', 'max:40'],

            'form_title' => ['nullable', 'string', 'max:80'],
            'form_text' => ['nullable', 'string', 'max:150'],
            'success_title' => ['nullable', 'string', 'max:80'],
            'success_text' => ['nullable', 'string', 'max:250'],
        ];

        foreach (ContactSetting::LISTS as $key => $limit) {
            $rules[$key] = ['sometimes', 'array', 'max:'.$limit[0]];
            $rules[$key.'.*'] = ['string', 'max:'.$limit[1]];
        }

        return $rules;
    }

    public function messages(): array
    {
        $out = [
            'phone.required' => 'Write the phone number.',
            'phone.regex' => 'Write a valid phone number, like +880 1XXX-XXXXXX.',
            'phone.max' => 'Write a valid phone number, like +880 1XXX-XXXXXX.',
            'whatsapp.regex' => 'Write a valid WhatsApp number, like +880 1XXX-XXXXXX.',
            'whatsapp.max' => 'Write a valid WhatsApp number, like +880 1XXX-XXXXXX.',
            'email.required' => 'Write the email address.',
            'email.email' => 'Write a valid email address.',
            'hero_title.required' => 'Write the main heading of the page.',
        ];
        foreach (ContactSetting::LISTS as $key => $limit) {
            $out[$key.'.max'] = 'You can add up to '.$limit[0].' lines.';
            $out[$key.'.*.max'] = 'Each line can be up to '.$limit[1].' characters.';
        }

        return $out;
    }
}
