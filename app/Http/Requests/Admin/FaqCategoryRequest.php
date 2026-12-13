<?php

namespace App\Http\Requests\Admin;

use App\Models\FaqCategory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

/**
 * POST /api/admin/faq/categories          name, is_active
 * PUT  /api/admin/faq/categories/{id}     shudhu je field pathabe
 */
class FaqCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->exists('name') && is_string($this->input('name'))) {
            $this->merge(['name' => trim(preg_replace('/\s+/u', ' ', $this->input('name')))]);
        }
    }

    public function rules(): array
    {
        $req = $this->isMethod('post') ? ['required'] : ['sometimes', 'required'];

        return [
            'name' => array_merge($req, ['string', 'max:40']),
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v) {
            if ($v->errors()->has('name') || ! $this->filled('name')) {
                return;
            }
            $name = (string) $this->input('name');
            if (in_array(mb_strtolower($name), FaqCategory::RESERVED, true)) {
                $v->errors()->add('name', '"All" is added on the website by itself. Use another name.');
                return;
            }
            $ignore = $this->route('id') ? (int) $this->route('id') : null;
            if (FaqCategory::nameTaken($name, $ignore)) {
                $v->errors()->add('name', 'A category with this name already exists.');
            }
        });
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Write the category name.',
            'name.max' => 'The category name can be up to 40 characters.',
        ];
    }
}
