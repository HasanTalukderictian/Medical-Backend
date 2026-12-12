<?php

namespace App\Http\Requests\Admin;

use App\Models\OnlineConsultation;
use App\Rules\SiteLink;
use Illuminate\Foundation\Http\FormRequest;

/**
 * PUT /api/admin/online-consultation  (form-data hole POST + _method=PUT)
 * heading, eyebrow, title, description, button_label, button_link,
 * image (optional), remove_image (1 dile chobi muche), image_alt, is_active
 */
class UpdateOnlineConsultationRequest extends FormRequest
{
    private const TEXT = ['heading', 'eyebrow', 'title', 'description', 'button_label', 'button_link', 'image_alt'];

    public function authorize(): bool
    {
        return true; // route er 'permission:home' middleware check kore
    }

    protected function prepareForValidation(): void
    {
        $data = [];
        foreach (self::TEXT as $key) {
            $v = $this->input($key);
            $data[$key] = is_string($v) ? trim($v) : $v;
        }
        $this->merge($data);
    }

    public function rules(): array
    {
        return [
            'heading' => ['required', 'string', 'max:80'],
            'eyebrow' => ['nullable', 'string', 'max:60'],
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:500'],
            // Button er lekha dile link o dite hobe (ar ulta)
            'button_label' => ['nullable', 'required_with:button_link', 'string', 'max:40'],
            'button_link' => ['nullable', 'required_with:button_label', 'string', 'max:255', new SiteLink()],
            'image' => [
                'sometimes',
                'file',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:'.OnlineConsultation::MAX_IMAGE_KB, // KB
                'dimensions:min_width='.OnlineConsultation::MIN_IMAGE_WIDTH.',min_height='.OnlineConsultation::MIN_IMAGE_HEIGHT.',max_width=6000,max_height=6000',
            ],
            'remove_image' => ['sometimes', 'boolean'],
            'image_alt' => ['nullable', 'string', 'max:150'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'heading.required' => 'Write the section heading.',
            'title.required' => 'Write the card title.',
            'button_label.required_with' => 'Write the button text, or clear the button link.',
            'button_link.required_with' => 'Write the button link, or clear the button text.',
            'image.mimes' => 'Use a JPG, PNG or WEBP image.',
            'image.max' => 'The image must be '.(OnlineConsultation::MAX_IMAGE_KB / 1024).' MB or smaller.',
            'image.dimensions' => 'The image must be at least '.OnlineConsultation::MIN_IMAGE_WIDTH.' x '.OnlineConsultation::MIN_IMAGE_HEIGHT.' pixels.',
            'image.uploaded' => 'The image could not be uploaded. It may be bigger than the server allows.',
        ];
    }
}
