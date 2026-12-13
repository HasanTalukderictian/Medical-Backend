<?php

namespace App\Http\Requests\Admin;

use App\Models\AccommodationSetting;
use Illuminate\Foundation\Http\FormRequest;

/**
 * PUT /api/admin/medical-accommodation/settings   (multipart)
 * - Lekha: AccommodationSetting::FIELDS. Je field pathabe shudhu oi gula bodlay.
 * - hero_points, steps, cities: array ba JSON lekha (jemon '["Delhi","Chennai"]')
 * - hero_image: notun chobi. remove_hero_image=1: chobi muche dey.
 */
class UpdateAccommodationSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // route er 'permission:medical_services' check kore
    }

    protected function prepareForValidation(): void
    {
        $data = [];
        foreach (AccommodationSetting::FIELDS as $key) {
            if ($this->exists($key)) {
                $v = $this->input($key);
                $data[$key] = is_string($v) ? trim($v) : $v;
            }
        }

        foreach (AccommodationSetting::LIST_FIELDS as $key) {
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
        $link = ['nullable', 'string', 'max:255', 'regex:'.AccommodationSetting::LINK_REGEX];

        return [
            'hero_badge' => ['nullable', 'string', 'max:40'],
            'hero_title' => ['sometimes', 'required', 'string', 'max:80'],
            'hero_highlight' => ['nullable', 'string', 'max:60'],
            'hero_text' => ['nullable', 'string', 'max:400'],
            'float_title' => ['nullable', 'string', 'max:40'],
            'float_text' => ['nullable', 'string', 'max:60'],
            'hero_btn_label' => ['nullable', 'string', 'max:30'],
            'talk_btn_label' => ['nullable', 'string', 'max:30'],
            'talk_btn_link' => array_merge($link, ['required_with:talk_btn_label']),

            'stays_label' => ['nullable', 'string', 'max:40'],
            'stays_title' => ['nullable', 'string', 'max:100'],
            'stays_text' => ['nullable', 'string', 'max:250'],
            'features_label' => ['nullable', 'string', 'max:40'],
            'features_title' => ['nullable', 'string', 'max:100'],
            'request_label' => ['nullable', 'string', 'max:40'],
            'request_title' => ['nullable', 'string', 'max:100'],
            'request_text' => ['nullable', 'string', 'max:300'],
            'faq_label' => ['nullable', 'string', 'max:40'],
            'faq_title' => ['nullable', 'string', 'max:100'],

            'cta_title' => ['nullable', 'string', 'max:100'],
            'cta_text' => ['nullable', 'string', 'max:300'],
            'cta_btn_label' => ['nullable', 'string', 'max:30'],
            'cta_btn_link' => array_merge($link, ['required_with:cta_btn_label']),
            'cta_btn2_label' => ['nullable', 'string', 'max:30'],
            'cta_btn2_link' => array_merge($link, ['required_with:cta_btn2_label']),

            'hero_points' => ['sometimes', 'array', 'max:'.AccommodationSetting::MAX_POINTS],
            'hero_points.*' => ['string', 'max:60'],
            'steps' => ['sometimes', 'array', 'max:'.AccommodationSetting::MAX_STEPS],
            'steps.*' => ['array'],
            'steps.*.title' => ['required', 'string', 'max:50'],
            'steps.*.text' => ['nullable', 'string', 'max:160'],
            'cities' => ['sometimes', 'array', 'max:'.AccommodationSetting::MAX_CITIES],
            'cities.*' => ['string', 'max:40', 'distinct:ignore_case'],

            'hero_image' => [
                'sometimes', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp',
                'max:'.AccommodationSetting::IMAGE_MAX_KB,
                'dimensions:min_width='.AccommodationSetting::IMAGE_MIN_WIDTH.',min_height='.AccommodationSetting::IMAGE_MIN_HEIGHT,
            ],
            'remove_hero_image' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        $linkMsg = 'Use a page link like /contact, or a full link starting with https://';

        return [
            'hero_title.required' => 'Write the main heading of the page.',
            'talk_btn_link.required_with' => 'Add a link for this button, like /contact.',
            'talk_btn_link.regex' => $linkMsg,
            'cta_btn_link.required_with' => 'Add a link for this button, like /contact.',
            'cta_btn_link.regex' => $linkMsg,
            'cta_btn2_link.required_with' => 'Add a link for this button, like /services/transport.',
            'cta_btn2_link.regex' => $linkMsg,
            'hero_points.max' => 'You can add up to '.AccommodationSetting::MAX_POINTS.' points.',
            'hero_points.*.max' => 'Each point can be up to 60 characters.',
            'steps.max' => 'You can add up to '.AccommodationSetting::MAX_STEPS.' steps.',
            'steps.*.title.required' => 'Every step needs a title.',
            'steps.*.title.max' => 'A step title can be up to 50 characters.',
            'steps.*.text.max' => 'A step text can be up to 160 characters.',
            'cities.max' => 'You can add up to '.AccommodationSetting::MAX_CITIES.' cities.',
            'cities.*.max' => 'A city name can be up to 40 characters.',
            'cities.*.distinct' => 'This city is already in the list.',
            'hero_image.image' => 'Use a JPG, PNG or WEBP photo.',
            'hero_image.mimes' => 'Use a JPG, PNG or WEBP photo.',
            'hero_image.max' => 'The photo must be 4 MB or smaller.',
            'hero_image.dimensions' => 'The photo must be at least '.AccommodationSetting::IMAGE_MIN_WIDTH.' x '.AccommodationSetting::IMAGE_MIN_HEIGHT.' px.',
        ];
    }
}
