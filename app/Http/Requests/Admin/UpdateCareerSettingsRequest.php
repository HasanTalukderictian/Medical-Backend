<?php

namespace App\Http\Requests\Admin;

use App\Models\CareerSetting;
use Illuminate\Foundation\Http\FormRequest;

/**
 * PUT /api/admin/career/settings
 * Lekha (CareerSetting::FIELDS) + benefits (array ba JSON lekha). Je field pathabe shudhu oi gula bodlay.
 */
class UpdateCareerSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // route er 'permission:career' check kore
    }

    protected function prepareForValidation(): void
    {
        $data = [];
        foreach (CareerSetting::FIELDS as $key) {
            if ($this->exists($key)) {
                $v = $this->input($key);
                $data[$key] = is_string($v) ? trim($v) : $v;
            }
        }
        if ($this->exists('benefits')) {
            $data['benefits'] = self::cleanList($this->input('benefits'));
        }
        $this->merge($data);
    }

    public function rules(): array
    {
        return [
            'hero_eyebrow' => ['nullable', 'string', 'max:60'],
            'hero_title' => ['sometimes', 'required', 'string', 'max:100'],
            'hero_text' => ['nullable', 'string', 'max:400'],
            'cta_title' => ['nullable', 'string', 'max:100'],
            'cta_text' => ['nullable', 'string', 'max:300'],
            'hr_email' => ['nullable', 'email', 'max:120'],
            'benefits' => ['sometimes', 'array', 'max:'.CareerSetting::BENEFITS_MAX],
            'benefits.*' => ['string', 'max:'.CareerSetting::BENEFIT_LENGTH],
        ];
    }

    public function messages(): array
    {
        return [
            'hero_title.required' => 'Please write the page title.',
            'hr_email.email' => 'Please enter a valid email.',
            'benefits.max' => 'You can add up to '.CareerSetting::BENEFITS_MAX.' benefits.',
            'benefits.*.max' => 'Each benefit can be up to '.CareerSetting::BENEFIT_LENGTH.' characters.',
        ];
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

        return $clean;
    }
}
