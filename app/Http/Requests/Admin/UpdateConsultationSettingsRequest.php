<?php

namespace App\Http\Requests\Admin;

use App\Models\ConsultationSetting;
use Illuminate\Foundation\Http\FormRequest;

/**
 * PUT /api/admin/medical-consultation/settings   (multipart)
 * - Lekha: ConsultationSetting::FIELDS. Je field pathabe shudhu oi gula bodlay.
 * - trust_points, specialties, steps, why_points: array ba JSON lekha (jemon '["Cardiology","Dental"]')
 * - why_image, why_inset_image: notun chobi. remove_why_image=1 / remove_why_inset_image=1: chobi muche dey.
 */
class UpdateConsultationSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // route er 'permission:medical_services' check kore
    }

    protected function prepareForValidation(): void
    {
        $data = [];
        foreach (ConsultationSetting::FIELDS as $key) {
            if ($this->exists($key)) {
                $v = $this->input($key);
                $data[$key] = is_string($v) ? trim($v) : $v;
            }
        }

        foreach (ConsultationSetting::LIST_FIELDS as $key) {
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
                $v = $key === 'steps' ? $this->cleanSteps($v) : $this->cleanStrings($v);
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
                continue; // khali ghor (Laravel '' ke null kore)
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
        $link = ['nullable', 'string', 'max:255', 'regex:'.ConsultationSetting::LINK_REGEX];

        $rules = [
            'hero_badge' => ['nullable', 'string', 'max:40'],
            'hero_title' => ['sometimes', 'required', 'string', 'max:100'],
            'hero_highlight' => ['nullable', 'string', 'max:60'],
            'hero_text' => ['nullable', 'string', 'max:400'],
            'hero_btn_label' => ['nullable', 'string', 'max:30'],
            'hero_btn_link' => array_merge($link, ['required_with:hero_btn_label']),
            'hero_btn2_label' => ['nullable', 'string', 'max:30'],
            'hero_btn2_link' => array_merge($link, ['required_with:hero_btn2_label']),

            'form_title' => ['nullable', 'string', 'max:80'],
            'form_text' => ['nullable', 'string', 'max:200'],

            'offers_label' => ['nullable', 'string', 'max:40'],
            'offers_title' => ['nullable', 'string', 'max:120'],
            'offers_text' => ['nullable', 'string', 'max:300'],
            'steps_label' => ['nullable', 'string', 'max:40'],
            'steps_title' => ['nullable', 'string', 'max:120'],

            'why_label' => ['nullable', 'string', 'max:40'],
            'why_title' => ['nullable', 'string', 'max:120'],
            'why_text' => ['nullable', 'string', 'max:500'],
            'why_card_title' => ['nullable', 'string', 'max:40'],
            'why_card_text' => ['nullable', 'string', 'max:60'],

            'faq_label' => ['nullable', 'string', 'max:40'],
            'faq_title' => ['nullable', 'string', 'max:100'],

            'cta_title' => ['nullable', 'string', 'max:100'],
            'cta_text' => ['nullable', 'string', 'max:300'],
            'cta_btn_label' => ['nullable', 'string', 'max:30'],
            'cta_btn_link' => array_merge($link, ['required_with:cta_btn_label']),
            'cta_btn2_label' => ['nullable', 'string', 'max:30'],
            'cta_btn2_link' => array_merge($link, ['required_with:cta_btn2_label']),

            'trust_points' => ['sometimes', 'array', 'max:'.ConsultationSetting::MAX_TRUST_POINTS],
            'trust_points.*' => ['string', 'max:60'],
            'specialties' => ['sometimes', 'array', 'min:1', 'max:'.ConsultationSetting::MAX_SPECIALTIES],
            'specialties.*' => ['string', 'max:60', 'distinct:ignore_case'],
            'steps' => ['sometimes', 'array', 'max:'.ConsultationSetting::MAX_STEPS],
            'steps.*' => ['array'],
            'steps.*.title' => ['required', 'string', 'max:50'],
            'steps.*.text' => ['nullable', 'string', 'max:160'],
            'why_points' => ['sometimes', 'array', 'max:'.ConsultationSetting::MAX_WHY_POINTS],
            'why_points.*' => ['string', 'max:80'],
        ];

        foreach (ConsultationSetting::IMAGES as $key => $size) {
            $rules[$key] = [
                'sometimes', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp',
                'max:'.ConsultationSetting::IMAGE_MAX_KB,
                'dimensions:min_width='.$size[0].',min_height='.$size[1],
            ];
            $rules['remove_'.$key] = ['sometimes', 'boolean'];
        }

        return $rules;
    }

    public function messages(): array
    {
        $linkMsg = 'Use a page link like /contact, or a full link starting with https://';
        $needLink = 'Add a link for this button, like /contact.';

        $out = [
            'hero_title.required' => 'Write the main heading of the page.',
            'hero_btn_link.required_with' => $needLink,
            'hero_btn_link.regex' => $linkMsg,
            'hero_btn2_link.required_with' => $needLink,
            'hero_btn2_link.regex' => $linkMsg,
            'cta_btn_link.required_with' => $needLink,
            'cta_btn_link.regex' => $linkMsg,
            'cta_btn2_link.required_with' => $needLink,
            'cta_btn2_link.regex' => $linkMsg,
            'trust_points.max' => 'You can add up to '.ConsultationSetting::MAX_TRUST_POINTS.' points.',
            'trust_points.*.max' => 'Each point can be up to 60 characters.',
            'specialties.min' => 'Add at least one specialty for the form.',
            'specialties.max' => 'You can add up to '.ConsultationSetting::MAX_SPECIALTIES.' specialties.',
            'specialties.*.max' => 'A specialty can be up to 60 characters.',
            'specialties.*.distinct' => 'This specialty is already in the list.',
            'steps.max' => 'You can add up to '.ConsultationSetting::MAX_STEPS.' steps.',
            'steps.*.title.required' => 'Every step needs a title.',
            'steps.*.title.max' => 'A step title can be up to 50 characters.',
            'steps.*.text.max' => 'A step text can be up to 160 characters.',
            'why_points.max' => 'You can add up to '.ConsultationSetting::MAX_WHY_POINTS.' points.',
            'why_points.*.max' => 'Each point can be up to 80 characters.',
        ];

        foreach (ConsultationSetting::IMAGES as $key => $size) {
            $out[$key.'.image'] = 'Use a JPG, PNG or WEBP photo.';
            $out[$key.'.mimes'] = 'Use a JPG, PNG or WEBP photo.';
            $out[$key.'.max'] = 'The photo must be 4 MB or smaller.';
            $out[$key.'.dimensions'] = 'The photo must be at least '.$size[0].' x '.$size[1].' px.';
        }

        return $out;
    }
}
