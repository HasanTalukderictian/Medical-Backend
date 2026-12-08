<?php

namespace App\Http\Requests\Admin;

use App\Models\Achievement;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * POST /api/admin/achievements
 * label, icon, value, suffix (optional), is_active
 */
class StoreAchievementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** Lekha trim kore, "1,000" lekhle comma bad dey */
    protected function prepareForValidation(): void
    {
        $data = [];
        foreach (['label', 'icon', 'suffix'] as $key) {
            if ($this->has($key)) {
                $v = $this->input($key);
                $data[$key] = is_string($v) ? trim($v) : $v;
            }
        }
        if ($this->has('value') && is_string($this->input('value'))) {
            $data['value'] = str_replace([',', ' '], '', trim($this->input('value')));
        }
        $this->merge($data);
    }

    public function rules(): array
    {
        return [
            'label' => ['required', 'string', 'max:60', $this->uniqueLabel()],
            'icon' => ['required', Rule::in(Achievement::ICONS)],
            'value' => ['required', 'integer', 'min:0', 'max:'.Achievement::MAX_VALUE],
            'suffix' => ['nullable', 'string', 'max:5'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    /** Eki naam er duita card na hoy (boro/choto hater akkhor alada dhore na) */
    protected function uniqueLabel(?int $ignoreId = null): Closure
    {
        return function ($attribute, $value, $fail) use ($ignoreId) {
            $exists = Achievement::query()
                ->whereRaw('LOWER(label) = ?', [mb_strtolower((string) $value)])
                ->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))
                ->exists();

            if ($exists) {
                $fail('A card with this label already exists.');
            }
        };
    }

    public function messages(): array
    {
        return [
            'label.required' => 'Write the label, for example "Hospitals".',
            'icon.in' => 'Choose an icon from the list.',
            'value.required' => 'Write the number.',
            'value.integer' => 'Write a whole number, like 75.',
            'value.min' => 'The number cannot be negative.',
            'value.max' => 'The number can be up to '.number_format(Achievement::MAX_VALUE).'.',
            'suffix.max' => 'The sign after the number can be up to 5 characters.',
        ];
    }
}
