<?php

namespace App\Http\Requests\Admin;

use App\Models\SisterSetting;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * POST /api/admin/sister-concerns/values           icon, title, text, is_active
 * PUT  /api/admin/sister-concerns/values/{value}   shudhu je field pathabe
 */
class SisterValueRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $data = [];
        foreach (['title', 'text'] as $key) {
            if ($this->has($key)) {
                $data[$key] = trim((string) $this->input($key));
            }
        }
        $this->merge($data);
    }

    public function rules(): array
    {
        $req = $this->isMethod('post') ? ['required'] : ['sometimes', 'required'];

        return [
            'icon' => array_merge($req, [Rule::in(SisterSetting::ICONS)]),
            'title' => array_merge($req, ['string', 'max:40']),
            'text' => array_merge($req, ['string', 'max:160']),
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'icon.required' => 'Choose an icon.',
            'icon.in' => 'Choose one of the icons.',
            'title.required' => 'Write the value, like "Trust".',
            'text.required' => 'Write one short line about it.',
            'text.max' => 'The text can be up to 160 characters.',
        ];
    }
}
