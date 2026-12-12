<?php

namespace App\Http\Requests\Admin;


use App\Models\AboutSetting;
use Illuminate\Foundation\Http\FormRequest;

/**
 * PUT /api/admin/about/settings  (chobi thakle POST + _method=PUT, multipart)
 * Lekha (AboutSetting::FIELDS, je gula pathabe shudhu oi gula bodlay)
 * + hero_image, story_image, remove_hero_image, remove_story_image
 */
class UpdateAboutSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // route er 'permission:company' check kore
    }

    protected function prepareForValidation(): void
    {
        $data = [];
        // Shudhu je field pathano hoyeche (na pathale ager lekha thake)
        foreach (AboutSetting::FIELDS as $key) {
            if ($this->exists($key)) {
                $v = $this->input($key);
                $data[$key] = is_string($v) ? trim($v) : $v;
            }
        }
        // Windows er \r\n -> \n
        if (isset($data['story_text']) && is_string($data['story_text'])) {
            $data['story_text'] = str_replace("\r\n", "\n", $data['story_text']);
        }
        $this->merge($data);
    }

    public function rules(): array
    {
        $link = ['nullable', 'string', 'max:255', 'regex:'.AboutSetting::LINK_REGEX];
        $image = ['sometimes', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:'.AboutSetting::MAX_IMAGE_KB,
            'dimensions:min_width='.AboutSetting::MIN_IMAGE_SIZE.',min_height='.AboutSetting::MIN_IMAGE_SIZE.',max_width=6000,max_height=6000'];

        return [
            'hero_badge' => ['nullable', 'string', 'max:40'],
            'hero_title' => ['sometimes', 'required', 'string', 'max:120'],
            'hero_highlight' => ['nullable', 'string', 'max:60'],
            'hero_title_end' => ['nullable', 'string', 'max:60'],
            'hero_text' => ['nullable', 'string', 'max:400'],
            'hero_btn1_label' => ['nullable', 'string', 'max:30'],
            'hero_btn1_link' => [...$link, 'required_with:hero_btn1_label'],
            'hero_btn2_label' => ['nullable', 'string', 'max:30'],
            'hero_btn2_link' => [...$link, 'required_with:hero_btn2_label'],
            'float_title' => ['nullable', 'string', 'max:40'],
            'float_text' => ['nullable', 'string', 'max:60'],

            'story_label' => ['nullable', 'string', 'max:40'],
            'story_title' => ['nullable', 'string', 'max:100'],
            'story_text' => ['nullable', 'string', 'max:2000'],

            'why_label' => ['nullable', 'string', 'max:40'],
            'why_title' => ['nullable', 'string', 'max:100'],
            'why_text' => ['nullable', 'string', 'max:300'],

            'cta_title' => ['nullable', 'string', 'max:120'],
            'cta_text' => ['nullable', 'string', 'max:300'],
            'cta_btn1_label' => ['nullable', 'string', 'max:30'],
            'cta_btn1_link' => [...$link, 'required_with:cta_btn1_label'],
            'cta_btn2_label' => ['nullable', 'string', 'max:30'],
            'cta_btn2_link' => [...$link, 'required_with:cta_btn2_label'],

            'hero_image' => $image,
            'story_image' => $image,
            'remove_hero_image' => ['sometimes', 'boolean'],
            'remove_story_image' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        $mb = AboutSetting::MAX_IMAGE_KB / 1024;
        $px = AboutSetting::MIN_IMAGE_SIZE;
        $out = [
            'hero_title.required' => 'Write the main heading of the page.',
            'story_text.max' => 'The story can be up to 2000 characters.',
        ];
        foreach (['hero_btn1', 'hero_btn2', 'cta_btn1', 'cta_btn2'] as $b) {
            $out[$b.'_link.required_with'] = 'Add a link for this button, like /contact.';
            $out[$b.'_link.regex'] = 'Use a page link like /contact, or a full link starting with https://';
        }
        foreach (['hero_image', 'story_image'] as $img) {
            $out[$img.'.image'] = 'Use a JPG, PNG or WEBP photo.';
            $out[$img.'.mimes'] = 'Use a JPG, PNG or WEBP photo.';
            $out[$img.'.max'] = "The photo must be {$mb} MB or smaller.";
            $out[$img.'.dimensions'] = "The photo must be at least {$px} x {$px} pixels.";
            $out[$img.'.uploaded'] = 'The photo could not be uploaded. It may be bigger than the server allows.';
        }

        return $out;
    }
}
