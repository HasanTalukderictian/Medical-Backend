<?php

namespace App\Http\Requests\Admin;

use App\Models\Testimonial;

/**
 * PUT /api/admin/testimonials/{testimonial}  (form-data hole POST + _method=PUT)
 * Shudhu je field pathabe sheta bodlabe.
 * Notun image dile purono file muche jay. remove_image=1 dile chobi muche jay.
 */
class UpdateTestimonialRequest extends StoreTestimonialRequest
{
    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'required', 'string', 'max:80'],
            'location' => ['sometimes', 'nullable', 'string', 'max:80'],
            'tag' => ['sometimes', 'nullable', 'string', 'max:50'],
            'rating' => ['sometimes', 'required', 'integer', 'min:1', 'max:5'],
            'text' => ['sometimes', 'required', 'string', 'min:20', 'max:'.Testimonial::MAX_TEXT],
            'image' => ['sometimes', ...self::imageRules()],
            'remove_image' => ['sometimes', 'boolean'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
