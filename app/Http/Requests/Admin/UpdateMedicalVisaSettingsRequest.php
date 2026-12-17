<?php

namespace App\Http\Requests\Admin;

use App\Models\MedicalVisaSetting;
use Illuminate\Foundation\Http\FormRequest;

/**
 * PUT /api/admin/medical-visa/settings   (FormData)
 * Lekha (MedicalVisaSetting::TEXT) + list (JSON lekha) + hero_image (file) / remove_hero_image=1
 * Je field pathabe shudhu oi gula bodlay.
 */
class UpdateMedicalVisaSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // route er 'permission:non_medical_services' check kore
    }

    protected function prepareForValidation(): void
    {
        $data = [];
        foreach (array_keys(MedicalVisaSetting::TEXT) as $key) {
            if ($this->exists($key)) {
                $v = $this->input($key);
                $data[$key] = is_string($v) ? trim($v) : $v;
            }
        }
        foreach (array_keys(MedicalVisaSetting::LISTS) as $key) {
            if ($this->exists($key)) {
                $data[$key] = self::cleanList($this->input($key));
            }
        }
        $this->merge($data);
    }

    public function rules(): array
    {
        $rules = [];
        foreach (MedicalVisaSetting::TEXT as $key => $max) {
            $rules[$key] = ['nullable', 'string', 'max:'.$max];
        }
        $rules['hero_title'] = ['sometimes', 'required', 'string', 'max:'.MedicalVisaSetting::TEXT['hero_title']];

        foreach (MedicalVisaSetting::LISTS as $key => $limit) {
            $rules[$key] = ['sometimes', 'array', 'max:'.$limit[0]];
            $rules[$key.'.*'] = ['string', 'max:'.$limit[1]];
        }

        $rules['hero_image'] = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:'.MedicalVisaSetting::IMAGE_MAX_KB];
        $rules['remove_hero_image'] = ['sometimes', 'boolean'];

        return $rules;
    }

    public function messages(): array
    {
        $mb = (int) (MedicalVisaSetting::IMAGE_MAX_KB / 1024);
        $out = [
            'hero_title.required' => 'Please write the main heading of the page.',
            'hero_image.image' => 'Please choose a JPG, PNG or WebP picture.',
            'hero_image.mimes' => 'Please choose a JPG, PNG or WebP picture.',
            'hero_image.max' => 'The picture is too big. Max '.$mb.'MB.',
            'hero_image.uploaded' => 'The picture could not be uploaded. Max '.$mb.'MB.',
        ];
        foreach (MedicalVisaSetting::LISTS as $key => $limit) {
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
}
