<?php

namespace App\Http\Requests\Admin;

use App\Models\Offer;
use App\Rules\SiteLink;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * POST /api/admin/offers  (form-data)
 * title, icon, link, text, image (optional), is_active
 */
class StoreOfferRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $trim = fn ($v) => is_string($v) ? trim($v) : $v;

        $data = [];
        foreach (['title', 'icon', 'link', 'text'] as $key) {
            if ($this->has($key)) {
                $data[$key] = $trim($this->input($key));
            }
        }
        $this->merge($data);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:80', $this->uniqueTitle()],
            'icon' => ['required', Rule::in(Offer::ICONS)],
            'link' => ['required', 'string', 'max:255', new SiteLink()],
            'text' => ['required', 'string', 'min:20', 'max:600'],
            'image' => ['nullable', ...self::imageRules()],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    /** Eki naam er duita card na hoy (boro/choto hater akkhor alada dhore na) */
    protected function uniqueTitle(?int $ignoreId = null): Closure
    {
        return function ($attribute, $value, $fail) use ($ignoreId) {
            $exists = Offer::query()
                ->whereRaw('LOWER(title) = ?', [mb_strtolower((string) $value)])
                ->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))
                ->exists();

            if ($exists) {
                $fail('A service with this title already exists.');
            }
        };
    }

    public static function imageRules(): array
    {
        return [
            'file',
            'image',
            'mimes:jpg,jpeg,png,webp',
            'max:'.Offer::MAX_IMAGE_KB, // KB
            'dimensions:min_width='.Offer::MIN_IMAGE_WIDTH.',min_height='.Offer::MIN_IMAGE_HEIGHT.',max_width=6000,max_height=6000',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Write the service title.',
            'icon.in' => 'Choose an icon from the list.',
            'link.required' => 'Write the page link, for example /services/hotel.',
            'text.required' => 'Write a short description.',
            'text.min' => 'The description should be at least 20 characters.',
            'image.mimes' => 'Use a JPG, PNG or WEBP image.',
            'image.max' => 'The image must be '.(Offer::MAX_IMAGE_KB / 1024).' MB or smaller.',
            'image.dimensions' => 'The image must be at least '.Offer::MIN_IMAGE_WIDTH.' x '.Offer::MIN_IMAGE_HEIGHT.' pixels.',
            'image.uploaded' => 'The image could not be uploaded. It may be bigger than the server allows.',
        ];
    }
}
