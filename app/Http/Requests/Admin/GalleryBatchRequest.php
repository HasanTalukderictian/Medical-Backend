<?php

namespace App\Http\Requests\Admin;

use App\Models\GalleryPhoto;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * POST /api/admin/gallery/photos/batch
 * ids[], action = show | hide | move | delete, gallery_category_id (move hole lagbe)
 */
class GalleryBatchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'ids' => ['required', 'array', 'min:1', 'max:'.GalleryPhoto::MAX_BATCH],
            'ids.*' => ['required', 'integer', 'distinct'],
            'action' => ['required', Rule::in(['show', 'hide', 'move', 'delete'])],
            'gallery_category_id' => ['required_if:action,move', 'nullable', 'integer', 'exists:gallery_categories,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'ids.required' => 'Select at least one photo.',
            'ids.max' => 'You can change up to '.GalleryPhoto::MAX_BATCH.' photos at once.',
            'action.in' => 'Choose show, hide, move or delete.',
            'gallery_category_id.required_if' => 'Choose the category to move the photos to.',
            'gallery_category_id.exists' => 'This category no longer exists. Choose another one.',
        ];
    }
}
