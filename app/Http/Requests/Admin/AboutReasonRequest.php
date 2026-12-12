<?php

namespace App\Http\Requests\Admin;

use App\Models\AboutReason;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * POST /api/admin/about/reasons             icon, title, text, is_active
 * PUT  /api/admin/about/reasons/{reason}    shudhu je field pathabe
 */
class AboutReasonRequest extends FormRequest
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
            'icon' => [...$req, Rule::in(AboutReason::ICONS)],
            'title' => [...$req, 'string', 'max:60'],
            'text' => [...$req, 'string', 'max:220'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'icon.required' => 'Choose an icon.',
            'icon.in' => 'Choose one of the icons.',
            'title.required' => 'Write the title, like "Trusted Hospitals".',
            'text.required' => 'Write one or two short lines about it.',
            'text.max' => 'The text can be up to 220 characters.',
        ];
    }
}
