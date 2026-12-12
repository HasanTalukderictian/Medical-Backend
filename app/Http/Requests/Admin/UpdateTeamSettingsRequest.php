<?php

namespace App\Http\Requests\Admin;

use App\Models\TeamSetting;
use Illuminate\Foundation\Http\FormRequest;

/**
 * PUT /api/admin/team/settings
 * Team page er shob heading / lekha (TeamSetting::FIELDS)
 */
class UpdateTeamSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // route er 'permission:company' check kore
    }

    protected function prepareForValidation(): void
    {
        $data = [];
        foreach (TeamSetting::FIELDS as $key) {
            $v = $this->input($key);
            $data[$key] = is_string($v) ? trim($v) : $v;
        }
        $this->merge($data);
    }

    public function rules(): array
    {
        return [
            'hero_chip' => ['nullable', 'string', 'max:40'],
            'hero_title' => ['required', 'string', 'max:80'],
            'hero_highlight' => ['nullable', 'string', 'max:60'],
            'hero_title_end' => ['nullable', 'string', 'max:60'],
            'hero_text' => ['nullable', 'string', 'max:400'],
            'members_label' => ['nullable', 'string', 'max:40'],
            'offices_value' => ['nullable', 'string', 'max:10'],
            'offices_label' => ['nullable', 'string', 'max:40'],
            'support_value' => ['nullable', 'string', 'max:10'],
            'support_label' => ['nullable', 'string', 'max:40'],
            'mosaic_badge' => ['nullable', 'string', 'max:60'],
            'leaders_label' => ['nullable', 'string', 'max:40'],
            'leaders_title' => ['nullable', 'string', 'max:100'],
            'people_label' => ['nullable', 'string', 'max:40'],
            'people_title' => ['nullable', 'string', 'max:100'],
            'people_text' => ['nullable', 'string', 'max:200'],
            'values_label' => ['nullable', 'string', 'max:40'],
            'values_title' => ['nullable', 'string', 'max:100'],
            'values_text' => ['nullable', 'string', 'max:200'],
        ];
    }

    public function messages(): array
    {
        return [
            'hero_title.required' => 'Write the main heading of the page.',
        ];
    }
}
