<?php

namespace App\Http\Requests\Admin;

use App\Models\HomePackage;
use App\Rules\SiteLink;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * POST /api/admin/home-packages  (form-data)
 * title, icon, items[], link (optional), is_popular, image (optional), is_active
 */
class StoreHomePackageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** Lekha trim kore, faka ar duplicate treatment bad dey */
    protected function prepareForValidation(): void
    {
        $data = [];
        foreach (['title', 'icon', 'link'] as $key) {
            if ($this->has($key)) {
                $v = $this->input($key);
                $data[$key] = is_string($v) ? trim($v) : $v;
            }
        }

        if ($this->has('items') && is_array($this->input('items'))) {
            $seen = [];
            $items = [];
            foreach ($this->input('items') as $item) {
                $item = is_string($item) ? trim($item) : $item;
                if ($item === '' || $item === null) {
                    continue;
                }
                $key = is_string($item) ? mb_strtolower($item) : $item;
                if (! isset($seen[$key])) {
                    $seen[$key] = true;
                    $items[] = $item;
                }
            }
            $data['items'] = $items;
        }

        $this->merge($data);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:80', $this->uniqueTitle()],
            'icon' => ['required', Rule::in(HomePackage::ICONS)],
            'items' => ['required', 'array', 'min:1', 'max:'.HomePackage::MAX_ITEMS],
            'items.*' => ['required', 'string', 'max:60'],
            'link' => ['nullable', 'string', 'max:255', new SiteLink()],
            'is_popular' => ['sometimes', 'boolean'],
            'image' => ['nullable', ...self::imageRules()],
            'is_active' => ['sometimes', 'boolean'],
            'estimated_cost' => ['nullable', 'string', 'max:60'],
        ];
    }

    /** Eki naam er duita card na hoy (boro/choto hater akkhor alada dhore na) */
    protected function uniqueTitle(?int $ignoreId = null): Closure
    {
        return function ($attribute, $value, $fail) use ($ignoreId) {
            $exists = HomePackage::query()
                ->whereRaw('LOWER(title) = ?', [mb_strtolower((string) $value)])
                ->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))
                ->exists();

            if ($exists) {
                $fail('A package with this title already exists.');
            }
        };
    }

    public static function imageRules(): array
    {
        return [
            'file',
            'image',
            'mimes:jpg,jpeg,png,webp',
            'max:'.HomePackage::MAX_IMAGE_KB, // KB
            'dimensions:min_width='.HomePackage::MIN_IMAGE_WIDTH.',min_height='.HomePackage::MIN_IMAGE_HEIGHT.',max_width=6000,max_height=6000',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Write the package title.',
            'icon.in' => 'Choose an icon from the list.',
            'items.required' => 'Add at least one treatment.',
            'items.min' => 'Add at least one treatment.',
            'items.max' => 'Use up to '.HomePackage::MAX_ITEMS.' treatments.',
            'items.*.max' => 'Each treatment can be up to 60 characters.',
            'image.mimes' => 'Use a JPG, PNG or WEBP image.',
            'image.max' => 'The image must be '.(HomePackage::MAX_IMAGE_KB / 1024).' MB or smaller.',
            'image.dimensions' => 'The image must be at least '.HomePackage::MIN_IMAGE_WIDTH.' x '.HomePackage::MIN_IMAGE_HEIGHT.' pixels.',
            'image.uploaded' => 'The image could not be uploaded. It may be bigger than the server allows.',
        ];
    }

    public function attributes(): array
    {
        return ['items.*' => 'treatment'];
    }
}
