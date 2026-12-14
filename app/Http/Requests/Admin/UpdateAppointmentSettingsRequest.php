<?php

namespace App\Http\Requests\Admin;

use App\Models\AppointmentSetting;
use Illuminate\Foundation\Http\FormRequest;

/**
 * PUT /api/admin/doctor-appointment/settings
 * - Lekha: AppointmentSetting::FIELDS. Je field pathabe shudhu oi gula bodlay.
 * - specialties, countries, how_steps, bring_points: array ba JSON lekha (jemon '["Cardiology","Dental"]')
 * - online_enabled: 1/0, booking_days: 3-60
 */
class UpdateAppointmentSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // route er 'permission:medical_services' check kore
    }

    protected function prepareForValidation(): void
    {
        $data = [];
        foreach (AppointmentSetting::FIELDS as $key) {
            if ($this->exists($key)) {
                $v = $this->input($key);
                $data[$key] = is_string($v) ? trim($v) : $v;
            }
        }

        foreach (AppointmentSetting::LIST_FIELDS as $key) {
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
                $v = $key === 'how_steps' ? $this->cleanSteps($v) : $this->cleanStrings($v);
            }
            $data[$key] = $v;
        }

        $this->merge($data);
    }

    /** Khali lekha bad, baki trim */
    private function cleanStrings(array $list): array
    {
        $out = [];
        foreach ($list as $item) {
            if ($item === null) {
                continue;
            }
            if (! is_scalar($item)) {
                $out[] = $item; // validation e dhora porbe
                continue;
            }
            $item = trim(preg_replace('/\s+/u', ' ', (string) $item));
            if ($item !== '') {
                $out[] = $item;
            }
        }

        return $out;
    }

    /** [{title, text}] - duitai khali hole bad */
    private function cleanSteps(array $list): array
    {
        $out = [];
        foreach ($list as $step) {
            if ($step === null) {
                continue;
            }
            if (! is_array($step)) {
                $out[] = $step;
                continue;
            }
            $title = isset($step['title']) && is_scalar($step['title']) ? trim((string) $step['title']) : '';
            $text = isset($step['text']) && is_scalar($step['text']) ? trim((string) $step['text']) : '';
            if ($title === '' && $text === '') {
                continue;
            }
            $out[] = ['title' => $title, 'text' => $text];
        }

        return $out;
    }

    public function rules(): array
    {
        $link = ['nullable', 'string', 'max:255', 'regex:'.AppointmentSetting::LINK_REGEX];

        return [
            'hero_badge' => ['nullable', 'string', 'max:40'],
            'hero_title' => ['sometimes', 'required', 'string', 'max:100'],
            'hero_highlight' => ['nullable', 'string', 'max:60'],
            'hero_text' => ['nullable', 'string', 'max:400'],

            'inperson_title' => ['sometimes', 'required', 'string', 'max:40'],
            'inperson_text' => ['nullable', 'string', 'max:80'],
            'online_enabled' => ['sometimes', 'boolean'],
            'online_title' => ['sometimes', 'nullable', 'string', 'max:40', 'required_if:online_enabled,1,true'],
            'online_text' => ['nullable', 'string', 'max:80'],

            'booking_days' => ['sometimes', 'required', 'integer', 'min:'.AppointmentSetting::MIN_BOOKING_DAYS, 'max:'.AppointmentSetting::MAX_BOOKING_DAYS],
            'date_note' => ['nullable', 'string', 'max:200'],

            'help_title' => ['nullable', 'string', 'max:60'],
            'help_text' => ['nullable', 'string', 'max:160'],
            'help_btn_label' => ['nullable', 'string', 'max:30'],
            'help_btn_link' => array_merge($link, ['required_with:help_btn_label']),

            'how_label' => ['nullable', 'string', 'max:40'],
            'how_title' => ['nullable', 'string', 'max:120'],
            'bring_label' => ['nullable', 'string', 'max:40'],
            'bring_title' => ['nullable', 'string', 'max:120'],
            'bring_text' => ['nullable', 'string', 'max:300'],

            'specialties' => ['sometimes', 'array', 'min:1', 'max:'.AppointmentSetting::MAX_SPECIALTIES],
            'specialties.*' => ['string', 'max:60', 'distinct:ignore_case'],
            'countries' => ['sometimes', 'array', 'min:1', 'max:'.AppointmentSetting::MAX_COUNTRIES],
            'countries.*' => ['string', 'max:60', 'distinct:ignore_case'],
            'how_steps' => ['sometimes', 'array', 'max:'.AppointmentSetting::MAX_HOW_STEPS],
            'how_steps.*' => ['array'],
            'how_steps.*.title' => ['required', 'string', 'max:50'],
            'how_steps.*.text' => ['nullable', 'string', 'max:160'],
            'bring_points' => ['sometimes', 'array', 'max:'.AppointmentSetting::MAX_BRING_POINTS],
            'bring_points.*' => ['string', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'hero_title.required' => 'Write the main heading of the page.',
            'inperson_title.required' => 'Write a name for the in-person visit.',
            'online_title.required_if' => 'Write a name for the online call, or turn the online call off.',
            'booking_days.min' => 'Show at least '.AppointmentSetting::MIN_BOOKING_DAYS.' days.',
            'booking_days.max' => 'You can show up to '.AppointmentSetting::MAX_BOOKING_DAYS.' days.',
            'booking_days.integer' => 'Write a number of days.',
            'help_btn_link.required_with' => 'Add a link for this button, like /contact.',
            'help_btn_link.regex' => 'Use a page link like /contact, or a full link starting with https://',
            'specialties.min' => 'Add at least one specialty.',
            'specialties.max' => 'You can add up to '.AppointmentSetting::MAX_SPECIALTIES.' specialties.',
            'specialties.*.max' => 'A specialty can be up to 60 characters.',
            'specialties.*.distinct' => 'This specialty is already in the list.',
            'countries.min' => 'Add at least one country.',
            'countries.max' => 'You can add up to '.AppointmentSetting::MAX_COUNTRIES.' countries.',
            'countries.*.max' => 'A country can be up to 60 characters.',
            'countries.*.distinct' => 'This country is already in the list.',
            'how_steps.max' => 'You can add up to '.AppointmentSetting::MAX_HOW_STEPS.' steps.',
            'how_steps.*.title.required' => 'Every step needs a title.',
            'how_steps.*.title.max' => 'A step title can be up to 50 characters.',
            'how_steps.*.text.max' => 'A step text can be up to 160 characters.',
            'bring_points.max' => 'You can add up to '.AppointmentSetting::MAX_BRING_POINTS.' points.',
            'bring_points.*.max' => 'Each point can be up to 100 characters.',
        ];
    }
}
