<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/**
 * POST /api/admin/about/points            text, is_active
 * PUT  /api/admin/about/points/{point}    shudhu je field pathabe
 */
class AboutPointRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('text')) {
            $this->merge(['text' => trim((string) $this->input('text'))]);
        }
    }

    public function rules(): array
    {
        $req = $this->isMethod('post') ? ['required'] : ['sometimes', 'required'];

        return [
            'text' => [...$req, 'string', 'max:120'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'text.required' => 'Write the line, like "Transparent and affordable treatment plans".',
            'text.max' => 'Keep the line under 120 characters.',
        ];
    }
}
