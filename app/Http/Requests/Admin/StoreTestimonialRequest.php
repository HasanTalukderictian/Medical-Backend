<?php

namespace App\Http\Requests\Admin;

use App\Models\Testimonial;
use Illuminate\Foundation\Http\FormRequest;

/**
 * POST /api/admin/testimonials  (form-data)
 * name, location, tag, rating, text, image (optional), is_active
 */
class StoreTestimonialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** Lekha trim kore */
    protected function prepareForValidation(): void
    {
        $data = [];
        foreach (['name', 'location', 'tag', 'text'] as $key) {
            if ($this->has($key)) {
                $v = $this->input($key);
                $data[$key] = is_string($v) ? trim($v) : $v;
            }
        }
        $this->merge($data);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:80'],
            'location' => ['nullable', 'string', 'max:80'],
            'tag' => ['nullable', 'string', 'max:50'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'text' => ['required', 'string', 'min:20', 'max:'.Testimonial::MAX_TEXT],
            'image' => ['nullable', ...self::imageRules()],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    public static function imageRules(): array
    {
        return [
            'file',
            'image',
            'mimes:jpg,jpeg,png,webp',
            'max:'.Testimonial::MAX_IMAGE_KB, // KB
            'dimensions:min_width='.Testimonial::MIN_IMAGE_SIZE.',min_height='.Testimonial::MIN_IMAGE_SIZE.',max_width=4000,max_height=4000',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Write the patient name.',
            'rating.required' => 'Choose a star rating.',
            'rating.min' => 'Choose 1 to 5 stars.',
            'rating.max' => 'Choose 1 to 5 stars.',
            'text.required' => 'Write what the patient said.',
            'text.min' => 'The review is too short. Write at least 20 characters.',
            'text.max' => 'The review can be up to '.Testimonial::MAX_TEXT.' characters.',
            'image.mimes' => 'Use a JPG, PNG or WEBP image.',
            'image.max' => 'The photo must be '.(Testimonial::MAX_IMAGE_KB / 1024).' MB or smaller.',
            'image.dimensions' => 'The photo must be at least '.Testimonial::MIN_IMAGE_SIZE.' x '.Testimonial::MIN_IMAGE_SIZE.' pixels.',
            'image.uploaded' => 'The photo could not be uploaded. It may be bigger than the server allows.',
        ];
    }
}
