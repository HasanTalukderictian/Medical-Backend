<?php

namespace App\Http\Requests\Admin;

use App\Models\GalleryCategory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

/**
 * POST /api/admin/gallery/categories              name, is_active
 * PUT  /api/admin/gallery/categories/{category}   shudhu je field pathabe
 */
class GalleryCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('name')) {
            $this->merge(['name' => preg_replace('/\s+/u', ' ', trim((string) $this->input('name')))]);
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

    /** "All" naam ar eki naam dui bar dewa jabe na */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v) {
            if ($v->errors()->has('name') || ! $this->has('name')) {
                return;
            }
            $name = (string) $this->input('name');
            if (in_array(mb_strtolower($name), GalleryCategory::RESERVED_NAMES, true)) {
                $v->errors()->add('name', 'The website already shows "All". Use another name.');
                return;
            }
            $category = $this->route('category');
            $ignore = $category instanceof GalleryCategory ? $category->id : null;
            if (GalleryCategory::nameTaken($name, $ignore)) {
                $v->errors()->add('name', 'A category with this name already exists.');
            }
        });
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Write the category name, like "Hospitals".',
            'name.max' => 'The name can be up to 40 characters.',
        ];
    }
}
