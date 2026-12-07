<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/**
 * PUT /api/admin/banner/slides/{slide}  (form-data hole POST + _method=PUT)
 * Shudhu je field pathabe sheta bodlabe. Notun image dile purono file muche jay.
 */
class UpdateBannerSlideRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'image' => ['sometimes', ...StoreBannerSlideRequest::imageRules()],
            'alt_text' => ['sometimes', 'nullable', 'string', 'max:150'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return (new StoreBannerSlideRequest())->messages();
    }
}
