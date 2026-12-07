<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/**
 * POST /api/admin/banner/slides  (form-data)
 * image: jpg/png/webp, 4 MB porjonto, kom kore 1200 x 500 px
 */
class StoreBannerSlideRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'image' => ['required', ...self::imageRules()],
            'alt_text' => ['nullable', 'string', 'max:150'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    public static function imageRules(): array
    {
        return [
            'file',
            'image',
            'mimes:jpg,jpeg,png,webp',
            'max:4096', // KB
            'dimensions:min_width=1200,min_height=500,max_width=6000,max_height=6000',
        ];
    }

    public function messages(): array
    {
        return [
            'image.required' => 'Choose an image for the slide.',
            'image.mimes' => 'Use a JPG, PNG or WEBP image.',
            'image.max' => 'The image must be 4 MB or smaller.',
            'image.dimensions' => 'The image must be at least 1200 x 500 pixels.',
            'image.uploaded' => 'The image could not be uploaded. It may be bigger than the server allows.',
        ];
    }
}
