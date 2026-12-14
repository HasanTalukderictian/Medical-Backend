<?php

namespace App\Http\Requests\Admin;

use App\Models\TeleSetting;
use App\Models\TeleStep;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * POST /api/admin/tele-consultation/{list}        list = highlights | steps | notices
 * PUT  /api/admin/tele-consultation/{list}/{id}   shudhu je field pathabe
 *
 * highlights : icon, title, text, is_active
 * steps      : title, text, image (file), remove_image=1, is_active
 * notices    : title, text, is_active
 */
class TeleItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    private function list(): string
    {
        return (string) $this->route('list');
    }

    protected function prepareForValidation(): void
    {
        $data = [];
        foreach (['icon', 'title', 'text'] as $key) {
            if ($this->exists($key) && is_string($this->input($key))) {
                $v = trim($this->input($key));
                $data[$key] = $key === 'text' ? $v : preg_replace('/\s+/u', ' ', $v);
            }
        }
        $this->merge($data);
    }

    public function rules(): array
    {
        $req = $this->isMethod('post') ? ['required'] : ['sometimes', 'required'];
        $active = ['sometimes', 'boolean'];

        if ($this->list() === 'steps') {
            return [
                'title' => array_merge($req, ['string', 'max:80']),
                'text' => ['nullable', 'string', 'max:300'],
                'image' => [
                    'sometimes', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp',
                    'max:'.TeleSetting::IMAGE_MAX_KB,
                    'dimensions:min_width='.TeleStep::IMAGE_MIN[0].',min_height='.TeleStep::IMAGE_MIN[1],
                ],
                'remove_image' => ['sometimes', 'boolean'],
                'is_active' => $active,
            ];
        }

        if ($this->list() === 'notices') {
            return [
                'title' => array_merge($req, ['string', 'max:60']),
                'text' => ['nullable', 'string', 'max:200'],
                'is_active' => $active,
            ];
        }

        return [
            'icon' => ['nullable', 'string', Rule::in(TeleSetting::ICONS)],
            'title' => array_merge($req, ['string', 'max:40']),
            'text' => ['nullable', 'string', 'max:160'],
            'is_active' => $active,
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Write a title.',
            'title.max' => 'The title is too long.',
            'text.max' => 'The text is too long.',
            'icon.in' => 'Choose an icon from the list.',
            'image.image' => 'Use a JPG, PNG or WEBP photo.',
            'image.mimes' => 'Use a JPG, PNG or WEBP photo.',
            'image.max' => 'The photo must be 4 MB or smaller.',
            'image.dimensions' => 'The photo must be at least '.TeleStep::IMAGE_MIN[0].' x '.TeleStep::IMAGE_MIN[1].' px.',
        ];
    }
}
