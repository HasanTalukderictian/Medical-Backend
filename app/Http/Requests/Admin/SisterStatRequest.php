<?php

namespace App\Http\Requests\Admin;

use App\Models\SisterStat;
use Illuminate\Foundation\Http\FormRequest;

/**
 * POST /api/admin/sister-concerns/stats          value, suffix, label, auto_count, is_active
 * PUT  /api/admin/sister-concerns/stats/{stat}   shudhu je field pathabe
 * auto_count = 1 hole value lage na (website e company er shonkha nije gune)
 */
class SisterStatRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $data = [];
        foreach (['suffix', 'label'] as $key) {
            if ($this->has($key)) {
                $data[$key] = trim((string) $this->input($key));
            }
        }
        // "5,000" -> "5000"
        if ($this->has('value')) {
            $data['value'] = str_replace([',', ' '], '', (string) $this->input('value'));
        }
        $this->merge($data);
    }

    public function rules(): array
    {
        $auto = $this->boolean('auto_count');
        if (! $this->has('auto_count') && $this->route('stat') instanceof SisterStat) {
            $auto = (bool) $this->route('stat')->auto_count;
        }

        if ($auto) {
            $value = ['sometimes', 'nullable', 'integer', 'min:0', 'max:'.SisterStat::MAX_VALUE];
        } else {
            // Notun number, ba "auto" theke "manual" e anle number lagbei
            $mustSend = $this->isMethod('post') || $this->has('auto_count');
            $value = $mustSend ? ['required'] : ['sometimes', 'required'];
            $value = array_merge($value, ['integer', 'min:0', 'max:'.SisterStat::MAX_VALUE]);
        }
        $req = $this->isMethod('post') ? ['required'] : ['sometimes', 'required'];

        return [
            'value' => $value,
            'suffix' => ['sometimes', 'nullable', 'string', 'max:5'],
            'label' => array_merge($req, ['string', 'max:40']),
            'auto_count' => ['sometimes', 'boolean'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'value.required' => 'Write the number, like 5000.',
            'value.integer' => 'Write a whole number only, like 5000.',
            'value.min' => 'The number cannot be below 0.',
            'value.max' => 'The number is too big.',
            'suffix.max' => 'Keep the sign short, like + or K+.',
            'label.required' => 'Write what the number means, like "Happy customers".',
        ];
    }
}
