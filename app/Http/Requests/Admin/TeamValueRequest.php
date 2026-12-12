<?php

namespace App\Http\Requests\Admin;

use App\Models\TeamValue;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * POST /api/admin/team/values              icon, title, text, is_active
 * PUT  /api/admin/team/values/{value}      shudhu je field pathabe
 */
class TeamValueRequest extends FormRequest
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
            'icon' => [...$req, Rule::in(TeamValue::ICONS)],
            'title' => [...$req, 'string', 'max:60'],
            'text' => [...$req, 'string', 'max:200'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'icon.in' => 'Choose one of the icons.',
            'title.required' => 'Write the promise title, like "Honest advice".',
            'text.required' => 'Write one short line about this promise.',
            'text.max' => 'The text can be up to 200 characters.',
        ];
    }
}
