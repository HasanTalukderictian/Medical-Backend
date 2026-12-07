<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * PUT /api/admin/banner/settings
 * JSON ba form-data duitai chole (buttons[0][label] ...).
 */
class UpdateBannerSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // route er 'permission:home' middleware check kore
    }

    public function rules(): array
    {
        // "/packages" ba "https://..." (javascript: / data: link atkay)
        $link = function ($attribute, $value, $fail) {
            $v = (string) $value;
            $relative = preg_match('#^/(?!/)[A-Za-z0-9\-._~/?=&%\#]*$#', $v);
            $absolute = filter_var($v, FILTER_VALIDATE_URL) && preg_match('#^https?://#i', $v);
            if (! $relative && ! $absolute) {
                $fail('Use a page link like /packages or a full https:// link.');
            }
        };

        return [
            'tag_text' => ['nullable', 'string', 'max:80'],
            'title' => ['required', 'string', 'max:120'],

            'typed_words' => ['required', 'array', 'min:1', 'max:6'],
            'typed_words.*' => ['required', 'string', 'max:40'],

            'description' => ['nullable', 'string', 'max:500'],

            'trust_points' => ['nullable', 'array', 'max:6'],
            'trust_points.*' => ['required', 'string', 'max:60'],

            // Frontend er MAX_BUTTONS = 5 er sathe mil
            'buttons' => ['nullable', 'array', 'max:5'],
            'buttons.*.label' => ['required', 'string', 'max:30'],
            'buttons.*.url' => ['required', 'string', 'max:255', $link],
            'buttons.*.style' => ['required', Rule::in(['green', 'glass'])],

            'stats' => ['nullable', 'array', 'max:4'],
            'stats.*.value' => ['required', 'string', 'max:12'],
            'stats.*.label' => ['required', 'string', 'max:40'],

            'slide_interval' => ['required', 'integer', 'min:3000', 'max:20000'],

            'address' => ['nullable', 'string', 'max:255'],
            'map_link' => ['nullable', 'url', 'max:500', 'starts_with:https://'],
            'email' => ['nullable', 'email', 'max:255'],
            'phones' => ['nullable', 'array', 'max:3'],
            'phones.*' => ['required', 'string', 'regex:/^\+?[0-9][0-9\s\-]{5,19}$/'],
        ];
    }

    /** Lekhar shuru/sheshe faka jayga muche, faka item bad dey */
    protected function prepareForValidation(): void
    {
        $clean = fn ($list) => is_array($list)
            ? array_values(array_filter(array_map(fn ($v) => is_string($v) ? trim($v) : $v, $list), fn ($v) => $v !== '' && $v !== null))
            : $list;

        $this->merge([
            'typed_words' => $clean($this->input('typed_words')),
            'trust_points' => $clean($this->input('trust_points')),
            'phones' => $clean($this->input('phones')),
        ]);
    }

    public function messages(): array
    {
        return [
            'typed_words.required' => 'Add at least one typing word.',
            'typed_words.max' => 'Use up to 6 typing words.',
            'buttons.max' => 'Use up to 5 buttons.',
            'phones.*.regex' => 'Enter a valid phone number.',
            'map_link.starts_with' => 'The map link must start with https://',
            'slide_interval.min' => 'Each slide should stay at least 3 seconds.',
        ];
    }

    public function attributes(): array
    {
        return [
            'typed_words.*' => 'typing word',
            'trust_points.*' => 'trust point',
            'buttons.*.label' => 'button label',
            'buttons.*.url' => 'button link',
            'stats.*.value' => 'stat value',
            'stats.*.label' => 'stat label',
            'phones.*' => 'phone',
        ];
    }
}
