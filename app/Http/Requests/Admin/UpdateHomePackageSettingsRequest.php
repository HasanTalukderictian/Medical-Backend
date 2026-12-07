<?php

namespace App\Http\Requests\Admin;

use App\Rules\SiteLink;
use Illuminate\Foundation\Http\FormRequest;

/**
 * PUT /api/admin/home-packages/settings
 * label, heading, highlight, subtitle, note, button_label, button_link, quote_link
 */
class UpdateHomePackageSettingsRequest extends FormRequest
{
    private const FIELDS = ['label', 'heading', 'highlight', 'subtitle', 'note', 'button_label', 'button_link', 'quote_link'];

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
            'subtitle' => ['nullable', 'string', 'max:300'],
            'note' => ['nullable', 'string', 'max:300'],
            // Button er lekha dile link o dite hobe (ar ulta)
            'button_label' => ['nullable', 'required_with:button_link', 'string', 'max:40'],
            'button_link' => ['nullable', 'required_with:button_label', 'string', 'max:255', new SiteLink()],
            'quote_link' => ['required', 'string', 'max:255', new SiteLink()],
        ];
    }

    public function messages(): array
    {
        return [
            'heading.required' => 'Write the section heading.',
            'button_label.required_with' => 'Write the button text, or clear the button link.',
            'button_link.required_with' => 'Write the button link, or clear the button text.',
            'quote_link.required' => 'Write the page link for the "Free Quote" button.',
        ];
    }
}
