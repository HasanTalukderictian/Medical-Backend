<?php

namespace App\Http\Requests\Admin;

use App\Models\TestimonialSetting;
use App\Rules\SiteLink;
use Illuminate\Foundation\Http\FormRequest;

/**
 * PUT /api/admin/testimonials/settings
 * label, heading, highlight, heading_end, subtitle, button_label, button_link, auto_seconds
 */
class UpdateTestimonialSettingsRequest extends FormRequest
{
    private const FIELDS = ['label', 'heading', 'highlight', 'heading_end', 'subtitle', 'button_label', 'button_link', 'auto_seconds'];

    public function authorize(): bool
    {
        return true; // route er 'permission:home' middleware check kore
    }

    protected function prepareForValidation(): void
    {
        $data = [];
        foreach (self::FIELDS as $key) {
            $v = $this->input($key);
            $data[$key] = is_string($v) ? trim($v) : $v;
        }
        $this->merge($data);
    }

    public function rules(): array
    {
        return [
            'label' => ['nullable', 'string', 'max:60'],
            'heading' => ['required', 'string', 'max:80'],
            'highlight' => ['nullable', 'string', 'max:60'],
            'heading_end' => ['nullable', 'string', 'max:60'],
            'subtitle' => ['nullable', 'string', 'max:300'],
            // Button er lekha dile link o dite hobe (ar ulta)
            'button_label' => ['nullable', 'required_with:button_link', 'string', 'max:40'],
            'button_link' => ['nullable', 'required_with:button_label', 'string', 'max:255', new SiteLink()],
            'auto_seconds' => ['required', 'integer', 'min:'.TestimonialSetting::MIN_SECONDS, 'max:'.TestimonialSetting::MAX_SECONDS],
        ];
    }

    public function messages(): array
    {
        return [
            'heading.required' => 'Write the section heading.',
            'button_label.required_with' => 'Write the button text, or clear the button link.',
            'button_link.required_with' => 'Write the button link, or clear the button text.',
            'auto_seconds.required' => 'Choose how many seconds each review stays.',
            'auto_seconds.min' => 'Use at least '.TestimonialSetting::MIN_SECONDS.' seconds.',
            'auto_seconds.max' => 'Use up to '.TestimonialSetting::MAX_SECONDS.' seconds.',
        ];
    }
}
