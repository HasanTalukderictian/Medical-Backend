<?php

namespace App\Http\Requests\Admin;

use App\Models\AirAmbulanceSetting;
use Illuminate\Foundation\Http\FormRequest;

/**
 * PUT /api/admin/air-ambulance/settings   (multipart, admin page POST + _method=PUT pathay)
 * - Lekha: AirAmbulanceSetting::FIELDS. Je field pathabe shudhu oi gula bodlay.
 * - hero_points, cities: array ba JSON lekha (jemon '["A","B"]')
 * - hero_image: notun chobi. remove_hero_image=1: chobi muche dey.
 */
class UpdateAirSettingsRequest extends FormRequest
{
    /** list field => [max item, max lekha] */
    private const LISTS = [
        'hero_points' => [AirAmbulanceSetting::MAX_HERO_POINTS, 60],
        'cities' => [AirAmbulanceSetting::MAX_CITIES, 40],
    ];

    public function authorize(): bool
    {
        return true; // route er 'permission:medical_services' check kore
    }

    protected function prepareForValidation(): void
    {
        $data = [];
        foreach (AirAmbulanceSetting::FIELDS as $key) {
            if ($this->exists($key)) {
                $v = $this->input($key);
                $data[$key] = is_string($v) ? trim($v) : $v;
            }
        }

        foreach (array_keys(self::LISTS) as $key) {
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
        $rules = [
            'hotline' => ['sometimes', 'required', 'string', 'max:30', 'regex:'.AirAmbulanceSetting::PHONE_REGEX],

            'hero_badge' => ['nullable', 'string', 'max:40'],
            'hero_title' => ['sometimes', 'required', 'string', 'max:100'],
            'hero_highlight' => ['nullable', 'string', 'max:80'],
            'hero_text' => ['nullable', 'string', 'max:400'],
            'hero_btn_label' => ['nullable', 'string', 'max:30'],
            'hero_call_label' => ['nullable', 'string', 'max:30'],
            'hero_card_title' => ['nullable', 'string', 'max:40'],
            'hero_card_text' => ['nullable', 'string', 'max:60'],

            'alert_title' => ['nullable', 'string', 'max:80'],
            'alert_text' => ['nullable', 'string', 'max:200'],

            'services_label' => ['nullable', 'string', 'max:40'],
            'services_title' => ['nullable', 'string', 'max:120'],
            'services_text' => ['nullable', 'string', 'max:300'],
            'benefits_label' => ['nullable', 'string', 'max:40'],
            'benefits_title' => ['nullable', 'string', 'max:120'],

            'request_label' => ['nullable', 'string', 'max:40'],
            'request_title' => ['nullable', 'string', 'max:120'],
            'request_text' => ['nullable', 'string', 'max:300'],
            'form_title' => ['nullable', 'string', 'max:80'],

            'cta_title' => ['nullable', 'string', 'max:120'],
            'cta_text' => ['nullable', 'string', 'max:300'],
            'cta_call_label' => ['nullable', 'string', 'max:30'],
            'cta_btn2_label' => ['nullable', 'string', 'max:30'],
            'cta_btn2_link' => ['nullable', 'string', 'max:255', 'regex:'.AirAmbulanceSetting::LINK_REGEX, 'required_with:cta_btn2_label'],
        ];

        foreach (self::LISTS as $key => $limit) {
            $rules[$key] = ['sometimes', 'array', 'max:'.$limit[0]];
            $rules[$key.'.*'] = ['string', 'max:'.$limit[1]];
        }

        foreach (AirAmbulanceSetting::IMAGES as $key => $size) {
            $rules[$key] = [
                'sometimes', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp',
                'max:'.AirAmbulanceSetting::IMAGE_MAX_KB,
                'dimensions:min_width='.$size[0].',min_height='.$size[1],
            ];
            $rules['remove_'.$key] = ['sometimes', 'boolean'];
        }

        return $rules;
    }

    public function messages(): array
    {
        $out = [
            'hotline.required' => 'Write the emergency phone number.',
            'hotline.regex' => 'Write a valid phone number, like +880 1XXX-XXXXXX.',
            'hotline.max' => 'Write a valid phone number, like +880 1XXX-XXXXXX.',
            'hero_title.required' => 'Write the main heading of the page.',
            'cta_btn2_link.required_with' => 'Add a link for this button, like /contact.',
            'cta_btn2_link.regex' => 'Use a page link like /contact, or a full link starting with https://',
            'hero_points.max' => 'You can add up to '.AirAmbulanceSetting::MAX_HERO_POINTS.' points.',
            'hero_points.*.max' => 'Each point can be up to 60 characters.',
            'cities.max' => 'You can add up to '.AirAmbulanceSetting::MAX_CITIES.' cities.',
            'cities.*.max' => 'Each city can be up to 40 characters.',
        ];
        foreach (AirAmbulanceSetting::IMAGES as $key => $size) {
            $out[$key.'.image'] = 'Use a JPG, PNG or WEBP photo.';
            $out[$key.'.mimes'] = 'Use a JPG, PNG or WEBP photo.';
            $out[$key.'.max'] = 'The photo must be 4 MB or smaller.';
            $out[$key.'.dimensions'] = 'The photo must be at least '.$size[0].' x '.$size[1].' px.';
        }

        return $out;
    }
}
