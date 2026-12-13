<?php

namespace App\Http\Requests\Admin;

use App\Models\AccommodationBooking;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * PUT /api/admin/medical-accommodation/bookings/{booking}
 * status (new | contacted | booked | closed), admin_note
 */
class UpdateAccommodationBookingRequest extends FormRequest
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
            'status' => ['sometimes', 'required', Rule::in(AccommodationBooking::STATUSES)],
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
