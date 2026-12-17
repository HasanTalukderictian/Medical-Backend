<?php

namespace App\Http\Requests\Admin;

use App\Models\Hospital;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * POST /api/admin/hospitals          notun hospital (dorkari field lagbei)
 * PUT  /api/admin/hospitals/{id}     edit. Show/hide er jonno shudhu "active" pathano jay.
 *
 * List:    specialties[], accreditations[], highlights[], facilities[]
 * Table:   treatments[0][name], treatments[0][stay] ...
 * Chobi:   image (cover), remove_image=1
 * Gallery: gallery[] = notun file, gallery_keep[] = ager je chobi gula thakbe (path)
 */
class HospitalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // route er 'permission:hospitals' check kore
    }

    private static function oneLine($v): string
    {
        return trim(preg_replace('/\s+/u', ' ', (string) $v));
    }

    /** String (JSON / comma) ba array -> trim kora, duplicate chara list */
    private static function cleanList($list): array
    {
        if (is_string($list)) {
            $decoded = json_decode($list, true);
            $list = is_array($decoded) ? $decoded : preg_split('/[\n,]/u', $list);
        }
        $clean = [];
        foreach ((array) $list as $item) {
            if (is_array($item)) {
                continue;
            }
            $item = self::oneLine($item);
            if ($item !== '' && ! in_array($item, $clean, true)) {
                $clean[] = $item;
            }
        }

        return $clean;
    }

    protected function prepareForValidation(): void
    {
        $data = [];
        foreach (['name', 'city', 'address'] as $key) {
            if ($this->exists($key) && is_string($this->input($key))) {
                $data[$key] = self::oneLine($this->input($key));
            }
        }
        if ($this->exists('country') && is_string($this->input('country'))) {
            $data['country'] = strtolower(trim($this->input('country')));
        }
        foreach (['description', 'about'] as $key) {
            if ($this->exists($key) && is_string($this->input($key))) {
                $data[$key] = trim(str_replace("\r", '', $this->input($key)));
            }
        }
        foreach (['specialties', 'accreditations', 'highlights', 'facilities', 'gallery_keep'] as $key) {
            if ($this->exists($key)) {
                $data[$key] = self::cleanList($this->input($key));
            }
        }
        if ($this->exists('treatments')) {
            $rows = $this->input('treatments');
            if (is_string($rows)) {
                $decoded = json_decode($rows, true);
                $rows = is_array($decoded) ? $decoded : [];
            }
            $clean = [];
            foreach ((array) $rows as $row) {
                if (! is_array($row)) {
                    continue;
                }
                $name = self::oneLine($row['name'] ?? '');
                $stay = self::oneLine($row['stay'] ?? '');
                if ($name !== '' || $stay !== '') {
                    $clean[] = ['name' => $name, 'stay' => $stay];
                }
            }
            $data['treatments'] = $clean;
        }
        $this->merge($data);
    }

    public function rules(): array
    {
        $post = $this->isMethod('post');
        $must = $post ? ['required'] : ['sometimes', 'required'];
        $kb = Hospital::IMAGE_MAX_KB;

        return [
            'name' => array_merge($must, ['string', 'min:2', 'max:150']),
            'country' => array_merge($must, ['string', Rule::in(array_keys(Hospital::COUNTRIES))]),
            'city' => array_merge($must, ['string', 'max:80']),
            'address' => ['nullable', 'string', 'max:200'],
            'beds' => ['nullable', 'integer', 'min:1', 'max:10000'],
            'rating' => ['nullable', 'numeric', 'min:0', 'max:5'],
            'reviews' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            'founded' => ['nullable', 'integer', 'min:1800', 'max:'.date('Y')],
            'description' => ['nullable', 'string', 'max:1000'],
            'about' => ['nullable', 'string', 'max:5000'],

            // Notun hospital e kom-poshe ekta specialty lagbe
            'specialties' => $post ? ['required', 'array', 'min:1', 'max:20'] : ['sometimes', 'array', 'min:1', 'max:20'],
            'specialties.*' => ['string', 'max:60'],
            'accreditations' => ['sometimes', 'array', 'max:10'],
            'accreditations.*' => ['string', 'max:30'],
            'highlights' => ['sometimes', 'array', 'max:8'],
            'highlights.*' => ['string', 'max:120'],
            'facilities' => ['sometimes', 'array', 'max:20'],
            'facilities.*' => ['string', 'max:100'],
            'treatments' => ['sometimes', 'array', 'max:15'],
            'treatments.*.name' => ['required', 'string', 'max:100'],
            'treatments.*.stay' => ['nullable', 'string', 'max:40'],

            'featured' => ['sometimes', 'boolean'],
            'active' => ['sometimes', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:'.$kb],
            'remove_image' => ['sometimes', 'boolean'],
            'gallery' => ['sometimes', 'array', 'max:'.Hospital::GALLERY_MAX],
            'gallery.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:'.$kb],
            'gallery_keep' => ['sometimes', 'array'],
            'gallery_keep.*' => ['string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        $mb = round(Hospital::IMAGE_MAX_KB / 1024, 1);

        return [
            'name.required' => 'Enter the hospital name.',
            'name.min' => 'Enter the hospital name.',
            'name.max' => 'The name can be up to 150 characters.',
            'country.required' => 'Choose a country.',
            'country.in' => 'Choose a country from the list.',
            'city.required' => 'Enter the city.',
            'city.max' => 'The city can be up to 80 characters.',
            'address.max' => 'The address can be up to 200 characters.',
            'beds.integer' => 'Enter a whole number.',
            'beds.min' => 'Enter a whole number.',
            'beds.max' => 'Beds can be up to 10,000.',
            'rating.numeric' => 'Rating is between 0 and 5.',
            'rating.min' => 'Rating is between 0 and 5.',
            'rating.max' => 'Rating is between 0 and 5.',
            'reviews.integer' => 'Enter a whole number.',
            'reviews.min' => 'Enter a whole number.',
            'reviews.max' => 'Enter a smaller number.',
            'founded.integer' => 'Enter a year, e.g. 1983.',
            'founded.min' => 'Enter a year, e.g. 1983.',
            'founded.max' => 'The year cannot be in the future.',
            'description.max' => 'The description can be up to 1000 characters.',
            'about.max' => 'About can be up to 5000 characters.',
            'specialties.required' => 'Pick at least one specialty.',
            'specialties.min' => 'Pick at least one specialty.',
            'specialties.max' => 'You can pick up to 20 specialties.',
            'accreditations.max' => 'You can pick up to 10 accreditations.',
            'highlights.max' => 'You can add up to 8 highlights.',
            'highlights.*.max' => 'Each highlight can be up to 120 characters.',
            'facilities.max' => 'You can add up to 20 facilities.',
            'facilities.*.max' => 'Each facility can be up to 100 characters.',
            'treatments.max' => 'You can add up to 15 treatments.',
            'treatments.*.name.required' => 'Enter the treatment name, or remove the row.',
            'treatments.*.name.max' => 'Treatment name can be up to 100 characters.',
            'treatments.*.stay.max' => 'Stay can be up to 40 characters.',
            'image.image' => 'Use a JPG, PNG or WEBP image.',
            'image.mimes' => 'Use a JPG, PNG or WEBP image.',
            'image.max' => 'Image must be smaller than '.$mb.' MB.',
            'image.uploaded' => 'The image could not be uploaded. Try a file smaller than '.$mb.' MB.',
            'gallery.max' => 'The gallery can have up to '.Hospital::GALLERY_MAX.' photos.',
            'gallery.*.image' => 'Gallery photos must be JPG, PNG or WEBP.',
            'gallery.*.mimes' => 'Gallery photos must be JPG, PNG or WEBP.',
            'gallery.*.max' => 'Each gallery photo must be smaller than '.$mb.' MB.',
            'gallery.*.uploaded' => 'A gallery photo could not be uploaded. Try a file smaller than '.$mb.' MB.',
        ];
    }
}
