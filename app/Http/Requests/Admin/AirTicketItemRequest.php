<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/**
 * POST /api/admin/air-ticket/{type}        (notun: dorkari field lagbei)
 * PUT  /api/admin/air-ticket/{type}/{id}   (je field pathabe shudhu oi gula; on/off er jonno shudhu is_active)
 * {type} = routes | steps
 *   routes: city, country
 *   steps:  title, text
 */
class AirTicketItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // route er 'permission:...' check kore
    }

    protected function prepareForValidation(): void
    {
        $data = [];
        foreach (['city', 'country', 'title', 'text'] as $key) {
            if ($this->exists($key) && is_string($this->input($key))) {
                $data[$key] = trim(preg_replace('/\s+/u', ' ', $this->input($key)));
            }
        }
        $this->merge($data);
    }

    public function rules(): array
    {
        $must = $this->isMethod('post') ? ['required'] : ['sometimes', 'required'];
        $rules = ['is_active' => ['sometimes', 'boolean']];

        if ($this->route('type') === 'routes') {
            $rules['city'] = array_merge($must, ['string', 'max:60']);
            $rules['country'] = ['nullable', 'string', 'max:60'];
        } else {
            $rules['title'] = array_merge($must, ['string', 'max:60']);
            $rules['text'] = ['nullable', 'string', 'max:200'];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'city.required' => 'Please write the city name.',
            'city.max' => 'The city name can be up to 60 characters.',
            'country.max' => 'The country name can be up to 60 characters.',
            'title.required' => 'Please write the heading.',
            'title.max' => 'The heading can be up to 60 characters.',
            'text.max' => 'The short text can be up to 200 characters.',
        ];
    }
}
