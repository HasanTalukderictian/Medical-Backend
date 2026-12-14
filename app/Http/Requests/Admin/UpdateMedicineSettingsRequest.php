<?php

namespace App\Http\Requests\Admin;

use App\Models\MedicineSetting;
use Illuminate\Foundation\Http\FormRequest;

/**
 * PUT /api/admin/medicine/settings
 * - Lekha: MedicineSetting::FIELDS. Je field pathabe shudhu oi gula bodlay.
 * - List (hero_points, track_steps, request_points, notice_points): array ba JSON lekha
 * - track_show (0/1), track_done (koyta step shesh)
 */
class UpdateMedicineSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // route er 'permission:medical_services' check kore
    }

    protected function prepareForValidation(): void
    {
        $data = [];
        foreach (MedicineSetting::FIELDS as $key) {
            if ($this->exists($key)) {
                $v = $this->input($key);
                $data[$key] = is_string($v) ? trim($v) : $v;
            }
        }

        foreach (array_keys(MedicineSetting::LISTS) as $key) {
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
        $phone = ['sometimes', 'required', 'string', 'max:30', 'regex:'.MedicineSetting::PHONE_REGEX];

        $rules = [
            'hotline' => $phone,
            'whatsapp' => $phone,

            'hero_badge' => ['nullable', 'string', 'max:40'],
            'hero_title' => ['sometimes', 'required', 'string', 'max:100'],
            'hero_highlight' => ['nullable', 'string', 'max:80'],
            'hero_text' => ['nullable', 'string', 'max:500'],
            'hero_btn_label' => ['nullable', 'string', 'max:30'],
            'hero_wa_label' => ['nullable', 'string', 'max:30'],

            'track_show' => ['sometimes', 'boolean'],
            'track_code' => ['nullable', 'string', 'max:20'],
            'track_temp' => ['nullable', 'string', 'max:12'],
            'track_from' => ['nullable', 'string', 'max:40'],
            'track_from_text' => ['nullable', 'string', 'max:40'],
            'track_to' => ['nullable', 'string', 'max:40'],
            'track_to_text' => ['nullable', 'string', 'max:40'],
            'track_done' => ['sometimes', 'integer', 'min:0', 'max:'.MedicineSetting::LISTS['track_steps'][0]],

            'pillars_label' => ['nullable', 'string', 'max:40'],
            'pillars_title' => ['nullable', 'string', 'max:120'],
            'pillars_text' => ['nullable', 'string', 'max:300'],
            'steps_label' => ['nullable', 'string', 'max:40'],
            'steps_title' => ['nullable', 'string', 'max:120'],
            'steps_text' => ['nullable', 'string', 'max:300'],
            'cats_label' => ['nullable', 'string', 'max:40'],
            'cats_title' => ['nullable', 'string', 'max:120'],
            'cats_text' => ['nullable', 'string', 'max:300'],
            'cats_note' => ['nullable', 'string', 'max:250'],

            'request_label' => ['nullable', 'string', 'max:40'],
            'request_title' => ['nullable', 'string', 'max:120'],
            'request_text' => ['nullable', 'string', 'max:300'],
            'call_label' => ['nullable', 'string', 'max:40'],
            'form_note' => ['nullable', 'string', 'max:150'],

            'notice_title' => ['nullable', 'string', 'max:80'],
        ];

        foreach (MedicineSetting::LISTS as $key => $limit) {
            $rules[$key] = ['sometimes', 'array', 'max:'.$limit[0]];
            $rules[$key.'.*'] = ['string', 'max:'.$limit[1]];
        }

        return $rules;
    }

    public function messages(): array
    {
        $out = [
            'hotline.required' => 'Write the pharmacist phone number.',
            'hotline.regex' => 'Write a valid phone number, like +880 1XXX-XXXXXX.',
            'hotline.max' => 'Write a valid phone number, like +880 1XXX-XXXXXX.',
            'whatsapp.required' => 'Write the WhatsApp number.',
            'whatsapp.regex' => 'Write a valid WhatsApp number, like +880 1XXX-XXXXXX.',
            'whatsapp.max' => 'Write a valid WhatsApp number, like +880 1XXX-XXXXXX.',
            'hero_title.required' => 'Write the main heading of the page.',
            'track_done.max' => 'Choose a step from the list.',
        ];
        foreach (MedicineSetting::LISTS as $key => $limit) {
            $out[$key.'.max'] = 'You can add up to '.$limit[0].' lines.';
            $out[$key.'.*.max'] = 'Each line can be up to '.$limit[1].' characters.';
        }

        return $out;
    }
}
