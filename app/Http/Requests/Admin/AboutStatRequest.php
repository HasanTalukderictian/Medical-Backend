<?php

namespace App\Http\Requests\Admin;

use App\Models\AboutStat;
use Illuminate\Foundation\Http\FormRequest;

/**
 * POST /api/admin/about/stats           value, suffix, label, is_active
 * PUT  /api/admin/about/stats/{stat}    shudhu je field pathabe
 */
class AboutStatRequest extends FormRequest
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
        $req = $this->isMethod('post') ? ['required'] : ['sometimes', 'required'];

        return [
            'value' => [...$req, 'integer', 'min:0', 'max:'.AboutStat::MAX_VALUE],
            'suffix' => ['sometimes', 'nullable', 'string', 'max:5'],
            'label' => [...$req, 'string', 'max:40'],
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
            'suffix.max' => 'Keep the sign short, like + or %.',
            'label.required' => 'Write what the number means, like "Patients Assisted".',
        ];
    }
}
