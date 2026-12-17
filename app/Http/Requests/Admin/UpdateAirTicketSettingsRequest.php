<?php

namespace App\Http\Requests\Admin;

use App\Models\AirTicketSetting;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

/**
 * PUT /api/admin/air-ticket/settings   (FormData)
 * Lekha (AirTicketSetting::TEXT) + hero_points (JSON) + city_groups (JSON) + default_from + max_travelers
 * + hero_image (file) / remove_hero_image=1. Je field pathabe shudhu oi gula bodlay.
 */
class UpdateAirTicketSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // route er 'permission:...' check kore
    }

    protected function prepareForValidation(): void
    {
        $data = [];
        foreach (array_merge(array_keys(AirTicketSetting::TEXT), ['default_from']) as $key) {
            if ($this->exists($key)) {
                $v = $this->input($key);
                $data[$key] = is_string($v) ? trim(preg_replace('/\s+/u', ' ', $v)) : $v;
            }
        }
        foreach (array_keys(AirTicketSetting::LISTS) as $key) {
            if ($this->exists($key)) {
                $data[$key] = self::cleanList($this->input($key));
            }
        }
        if ($this->exists('city_groups')) {
            $data['city_groups'] = self::cleanGroups($this->input('city_groups'));
        }
        $this->merge($data);
    }

    public function rules(): array
    {
        $rules = [];
        foreach (AirTicketSetting::TEXT as $key => $max) {
            $rules[$key] = ['nullable', 'string', 'max:'.$max];
        }
        $rules['hero_title'] = ['sometimes', 'required', 'string', 'max:'.AirTicketSetting::TEXT['hero_title']];

        foreach (AirTicketSetting::LISTS as $key => $limit) {
            $rules[$key] = ['sometimes', 'array', 'max:'.$limit[0]];
            $rules[$key.'.*'] = ['string', 'max:'.$limit[1]];
        }

        $len = AirTicketSetting::CITY_LENGTH;
        $rules['city_groups'] = ['sometimes', 'array', 'min:1', 'max:'.AirTicketSetting::CITY_COUNTRIES];
        $rules['city_groups.*'] = ['array'];
        $rules['city_groups.*.country'] = ['required', 'string', 'max:'.$len];
        $rules['city_groups.*.cities'] = ['required', 'array', 'min:1', 'max:'.AirTicketSetting::CITIES_PER_COUNTRY];
        $rules['city_groups.*.cities.*'] = ['string', 'max:'.$len];

        $rules['default_from'] = ['nullable', 'string', 'max:'.$len];
        $rules['max_travelers'] = ['sometimes', 'integer', 'min:1', 'max:'.AirTicketSetting::TRAVELERS_LIMIT];

        $rules['hero_image'] = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:'.AirTicketSetting::IMAGE_MAX_KB];
        $rules['remove_hero_image'] = ['sometimes', 'boolean'];

        return $rules;
    }

    /** "From" er shuru-r city ta dropdown er list e thakte hobe */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v) {
            if ($v->errors()->isNotEmpty()) {
                return;
            }
            $from = $this->input('default_from');
            if ($from === null || $from === '') {
                return;
            }
            $groups = $this->exists('city_groups') ? $this->input('city_groups') : AirTicketSetting::current()->city_groups;
            $cities = [];
            foreach ((array) $groups as $g) {
                foreach ((array) ($g['cities'] ?? []) as $c) {
                    $cities[] = mb_strtolower((string) $c);
                }
            }
            if (! in_array(mb_strtolower($from), $cities, true)) {
                $v->errors()->add('default_from', 'Pick a city that is in the city list.');
            }
        });
    }

    public function messages(): array
    {
        $mb = (int) (AirTicketSetting::IMAGE_MAX_KB / 1024);
        $out = [
            'hero_title.required' => 'Please write the main heading of the page.',
            'hero_image.image' => 'Please choose a JPG, PNG or WebP picture.',
            'hero_image.mimes' => 'Please choose a JPG, PNG or WebP picture.',
            'hero_image.max' => 'The picture is too big. Max '.$mb.'MB.',
            'hero_image.uploaded' => 'The picture could not be uploaded. Max '.$mb.'MB.',
            'city_groups.array' => 'The city list is not valid. Please try again.',
            'city_groups.min' => 'Add at least one country with a city.',
            'city_groups.max' => 'You can add up to '.AirTicketSetting::CITY_COUNTRIES.' countries.',
            'city_groups.*.country.required' => 'A country name is empty.',
            'city_groups.*.country.max' => 'A country name can be up to '.AirTicketSetting::CITY_LENGTH.' characters.',
            'city_groups.*.cities.required' => 'Every country needs at least one city.',
            'city_groups.*.cities.min' => 'Every country needs at least one city.',
            'city_groups.*.cities.max' => 'A country can have up to '.AirTicketSetting::CITIES_PER_COUNTRY.' cities.',
            'city_groups.*.cities.*.max' => 'A city name can be up to '.AirTicketSetting::CITY_LENGTH.' characters.',
            'max_travelers.min' => 'Allow at least 1 traveler.',
            'max_travelers.max' => 'You can allow up to '.AirTicketSetting::TRAVELERS_LIMIT.' travelers.',
            'max_travelers.integer' => 'Write a number.',
        ];
        foreach (AirTicketSetting::LISTS as $key => $limit) {
            $out[$key.'.array'] = 'The list is not valid. Please try again.';
            $out[$key.'.max'] = 'You can add up to '.$limit[0].' lines.';
            $out[$key.'.*.max'] = 'Each line can be up to '.$limit[1].' characters.';
        }

        return $out;
    }

    /** array / JSON lekha -> trim kora array (khali line bad) */
    public static function cleanList($v)
    {
        if ($v === null || $v === '') {
            return [];
        }
        if (is_string($v)) {
            $decoded = json_decode($v, true);
            $v = is_array($decoded) ? $decoded : $v; // bhul JSON hole "array" rule error dibe
        }
        if (! is_array($v)) {
            return $v;
        }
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

        return array_values($clean);
    }

    /** JSON / array -> [{country, cities[]}] (khali city bad, ek city dui bar thakle ekta) */
    public static function cleanGroups($v)
    {
        if ($v === null || $v === '') {
            return [];
        }
        if (is_string($v)) {
            $decoded = json_decode($v, true);
            $v = is_array($decoded) ? $decoded : $v;
        }
        if (! is_array($v)) {
            return $v;
        }
        $seen = [];
        $out = [];
        foreach ($v as $g) {
            if (! is_array($g)) {
                continue;
            }
            $country = isset($g['country']) && is_scalar($g['country']) ? trim(preg_replace('/\s+/u', ' ', (string) $g['country'])) : '';
            $cities = [];
            foreach ((array) ($g['cities'] ?? []) as $c) {
                if (! is_scalar($c)) {
                    continue;
                }
                $c = trim(preg_replace('/\s+/u', ' ', (string) $c));
                $k = mb_strtolower($c);
                if ($c === '' || isset($seen[$k])) {
                    continue;
                }
                $seen[$k] = true;
                $cities[] = $c;
            }
            if ($country === '' && count($cities) === 0) {
                continue; // puro khali row bad
            }
            $out[] = ['country' => $country, 'cities' => $cities];
        }

        return $out;
    }
}
