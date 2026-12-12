<?php

namespace App\Http\Requests\Admin;

use App\Models\GalleryPhoto;
use Illuminate\Foundation\Http\FormRequest;

/**
 * POST /api/admin/gallery/photos            (multipart) image, title, gallery_category_id, is_active
 *      title na dile file er naam theke banay ("hospital-front.jpg" -> "Hospital front")
 * PUT  /api/admin/gallery/photos/{photo}    (chobi bodlale POST + _method=PUT) shudhu je field pathabe
 */
class GalleryPhotoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('title')) {
            $this->merge(['title' => trim((string) $this->input('title'))]);
        }
    }

    public function rules(): array
    {
        $isNew = $this->isMethod('post');
        $w = GalleryPhoto::IMAGE_MIN_WIDTH;
        $h = GalleryPhoto::IMAGE_MIN_HEIGHT;

        return [
            'image' => [$isNew ? 'required' : 'sometimes', 'file', 'image', 'mimes:jpg,jpeg,png,webp',
                'max:'.GalleryPhoto::IMAGE_MAX_KB,
                "dimensions:min_width={$w},min_height={$h},max_width=8000,max_height=8000"],
            // Notun photo te faka title chole (file er naam nibe), edit e faka chole na
            'title' => $isNew ? ['nullable', 'string', 'max:100'] : ['sometimes', 'required', 'string', 'max:100'],
            'gallery_category_id' => [$isNew ? 'required' : 'sometimes', 'integer', 'exists:gallery_categories,id'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        $mb = GalleryPhoto::IMAGE_MAX_KB / 1024;
        $w = GalleryPhoto::IMAGE_MIN_WIDTH;
        $h = GalleryPhoto::IMAGE_MIN_HEIGHT;

        return [
            'image.required' => 'Choose a photo.',
            'image.image' => 'Use a JPG, PNG or WEBP photo.',
            'image.mimes' => 'Use a JPG, PNG or WEBP photo.',
            'image.max' => "The photo must be {$mb} MB or smaller.",
            'image.dimensions' => "The photo must be at least {$w} x {$h} pixels.",
            'image.uploaded' => 'The photo could not be uploaded. It may be bigger than the server allows.',
            'title.required' => 'Write a short title for the photo.',
            'title.max' => 'The title can be up to 100 characters.',
            'gallery_category_id.required' => 'Choose a category.',
            'gallery_category_id.exists' => 'This category no longer exists. Choose another one.',
        ];
    }
}
