<?php

namespace App\Http\Requests\Admin;

use App\Models\ContactPerk;
use Illuminate\Foundation\Http\FormRequest;

/**
 * POST /api/admin/contact-page/perks
 * PUT  /api/admin/contact-page/perks/{id}   shudhu je field pathabe
 * title, text, is_active
 */
class ContactPerkRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $data = [];
        foreach (['title', 'text'] as $key) {
            if ($this->exists($key) && is_string($this->input($key))) {
                $data[$key] = trim(preg_replace('/\s+/u', ' ', $this->input($key)));
            }
        }
        $this->merge($data);
    }

    public function rules(): array
    {
        $req = $this->isMethod('post') ? ['required'] : ['sometimes', 'required'];

        return [
            'title' => array_merge($req, ['string', 'max:'.ContactPerk::TITLE_MAX]),
            'text' => ['nullable', 'string', 'max:'.ContactPerk::TEXT_MAX],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Write a title.',
            'title.max' => 'The title is too long.',
            'text.max' => 'The text is too long.',
        ];
    }
}
