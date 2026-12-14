<?php

namespace App\Http\Requests\Admin;

use App\Models\MedicineRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * PUT /api/admin/medicine/requests/{medicineRequest}
 * status (new | quoted | ordered | delivered | cancelled), admin_note
 */
class UpdateMedicineRequestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('admin_note') && is_string($this->input('admin_note'))) {
            $this->merge(['admin_note' => trim($this->input('admin_note'))]);
        }
    }

    public function rules(): array
    {
        return [
            'status' => ['sometimes', 'required', Rule::in(MedicineRequest::STATUSES)],
            'admin_note' => ['sometimes', 'nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'status.in' => 'Choose a valid status.',
            'admin_note.max' => 'The note can be up to 1000 characters.',
        ];
    }
}
