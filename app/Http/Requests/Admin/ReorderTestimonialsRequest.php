<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/**
 * POST /api/admin/testimonials/reorder
 * Body: ids[] = notun order e review er id (shob review er id dite hobe)
 */
class ReorderTestimonialsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['required', 'integer', 'distinct', 'exists:testimonials,id'],
        ];
    }
}
