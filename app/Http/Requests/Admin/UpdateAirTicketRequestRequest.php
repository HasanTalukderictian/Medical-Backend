<?php

namespace App\Http\Requests\Admin;

use App\Models\AirTicketRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** PUT /api/admin/air-ticket/requests/{id}   status ar / ba admin_note */
class UpdateAirTicketRequestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->exists('admin_note') && is_string($this->input('admin_note'))) {
            $this->merge(['admin_note' => trim($this->input('admin_note'))]);
        }
    }

    public function rules(): array
    {
        return [
            'status' => ['sometimes', 'required', Rule::in(AirTicketRequest::STATUSES)],
            'admin_note' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'status.in' => 'Please choose a status from the list.',
            'admin_note.max' => 'The note can be up to 1000 characters.',
        ];
    }
}
