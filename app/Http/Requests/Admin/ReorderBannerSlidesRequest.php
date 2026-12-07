<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/**
 * POST /api/admin/banner/slides/reorder
 * Body: ids[] = notun order e slide er id (shob slide er id dite hobe)
 */
class ReorderBannerSlidesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['required', 'integer', 'distinct', 'exists:banner_slides,id'],
        ];
    }
}
