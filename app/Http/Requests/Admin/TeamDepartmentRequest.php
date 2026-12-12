<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;

/**
 * POST /api/admin/team/departments                 name, is_active
 * PUT  /api/admin/team/departments/{department}    name / is_active
 * Naam unique (boro/choto hater akkhor alada dhora hoy na).
 */
class TeamDepartmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('name')) {
            $this->merge(['name' => trim((string) $this->input('name'))]);
        }
    }

    public function rules(): array
    {
        $create = $this->isMethod('post');
        $current = $this->route('department');
        $ignoreId = $current ? $current->id : null;

        return [
            'name' => [
                ...($create ? ['required'] : ['sometimes', 'required']),
                'string',
                'max:40',
                function ($attribute, $value, $fail) use ($ignoreId) {
                    $exists = DB::table('team_departments')
                        ->whereRaw('LOWER(name) = ?', [mb_strtolower($value)])
                        ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                        ->exists();
                    if ($exists) {
                        $fail('A department with this name already exists.');
                    }
                },
            ],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Write the department name, like "Patient Care".',
            'name.max' => 'The name can be up to 40 characters.',
        ];
    }
}
