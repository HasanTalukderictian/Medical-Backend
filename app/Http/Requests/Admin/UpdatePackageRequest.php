<?php

namespace App\Http\Requests\Admin;

use App\Models\Package;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** ADMIN: package edit (FormData PUT -> POST + _method=PUT) */
class UpdatePackageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // make:request default false thake — ETA true kore dao
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:120'],
            'icon' => ['required', 'string', 'max:40'],
            'category' => ['required', Rule::in(Package::categoryValues())],
            'color' => ['required', 'string', 'regex:/^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/'],
            'cost_min' => ['required', 'integer', 'min:0', 'max:9999'],
            'cost_max' => ['required', 'integer', 'min:0', 'max:9999', 'gte:cost_min'],
            'is_active' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'remove_image' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'cost_max.gte' => 'Maximum cost minimum cost er cheye kom hote parbe na.',
            'image.max' => 'Image 3 MB er beshi hote parbe na.',
            'color.regex' => 'Color ekta hex code hote hobe (jemon #689f38).',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'title' => trim((string) $this->input('title')),
            'is_active' => $this->boolean('is_active'),
        ]);
    }
}
