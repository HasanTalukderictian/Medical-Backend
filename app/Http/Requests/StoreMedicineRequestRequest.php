<?php

namespace App\Http\Requests;

use App\Models\MedicineRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * WEBSITE: POST /api/medicine/requests  (multipart, login lage na)
 * name, phone, email, district, doctor, urgency, notes, agree
 * medicines: JSON lekha '[{"name":"...","qty":"..."}]' (ba array)
 * prescriptions[]: PDF / JPG / PNG (1-5 ta, protita 10 MB)
 * "md_trap" = lukano field (bot dhorar jonno). Manush eta puron kore na.
 */
class StoreMedicineRequestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $data = [];
        foreach (['name', 'phone', 'email', 'district', 'doctor'] as $key) {
            if ($this->has($key) && is_string($this->input($key))) {
                $data[$key] = trim(preg_replace('/\s+/u', ' ', $this->input($key)));
            }
        }
        if ($this->has('notes') && is_string($this->input('notes'))) {
            $data['notes'] = trim($this->input('notes'));
        }
        // Website "Regular" / "Urgent" pathale o chole
        $data['urgency'] = strtolower(trim((string) $this->input('urgency', 'regular'))) ?: 'regular';

        // Medicine list: JSON lekha -> array, khali row bad
        $list = $this->input('medicines');
        if (is_string($list)) {
            $decoded = json_decode($list, true);
            $list = is_array($decoded) ? $decoded : $list;
        }
        if (is_array($list)) {
            $clean = [];
            foreach ($list as $row) {
                if (! is_array($row)) {
                    $clean[] = $row;
                    continue;
                }
                $name = trim(preg_replace('/\s+/u', ' ', (string) ($row['name'] ?? '')));
                $qty = trim(preg_replace('/\s+/u', ' ', (string) ($row['qty'] ?? '')));
                if ($name !== '' || $qty !== '') {
                    $clean[] = ['name' => $name, 'qty' => $qty];
                }
            }
            $list = $clean;
        }
        $data['medicines'] = $list;

        $this->merge($data);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:80'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^\+?[0-9][0-9\s-]{6,24}$/'],
            'email' => ['nullable', 'email', 'max:120'],
            'district' => ['required', Rule::in(MedicineRequest::DISTRICTS)],
            'doctor' => ['nullable', 'string', 'max:120'],
            'urgency' => ['required', Rule::in(MedicineRequest::URGENCIES)],
            'notes' => ['nullable', 'string', 'max:1000'],
            'medicines' => ['required', 'array', 'min:1', 'max:'.MedicineRequest::MAX_MEDICINES],
            'medicines.*' => ['array'],
            'medicines.*.name' => ['required', 'string', 'max:120'],
            'medicines.*.qty' => ['nullable', 'string', 'max:30'],
            'prescriptions' => ['required', 'array', 'min:1', 'max:'.MedicineRequest::MAX_FILES],
            'prescriptions.*' => ['file', 'mimes:pdf,jpg,jpeg,png', 'max:'.MedicineRequest::FILE_MAX_KB],
            'agree' => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => "Please enter the patient's name.",
            'name.max' => 'The name is too long.',
            'phone.required' => 'Please enter a valid phone number.',
            'phone.regex' => 'Please enter a valid phone number.',
            'phone.max' => 'Please enter a valid phone number.',
            'email.email' => 'Please enter a valid email.',
            'email.max' => 'Please enter a valid email.',
            'district.required' => 'Please select your district.',
            'district.in' => 'Please select your district.',
            'doctor.max' => 'Please keep it shorter.',
            'urgency.required' => 'Please choose how soon you need it.',
            'urgency.in' => 'Please choose how soon you need it.',
            'notes.max' => 'Please keep it under 1000 characters.',
            'medicines.required' => 'Please add at least one medicine name.',
            'medicines.array' => 'Please add at least one medicine name.',
            'medicines.min' => 'Please add at least one medicine name.',
            'medicines.max' => 'You can add up to '.MedicineRequest::MAX_MEDICINES.' medicines.',
            'medicines.*.name.required' => 'Please write the medicine name in every row.',
            'medicines.*.name.max' => 'A medicine name is too long.',
            'medicines.*.qty.max' => 'A quantity is too long.',
            'prescriptions.required' => 'Please upload a valid prescription.',
            'prescriptions.min' => 'Please upload a valid prescription.',
            'prescriptions.max' => 'You can upload up to '.MedicineRequest::MAX_FILES.' files.',
            'prescriptions.*.file' => 'Only PDF, JPG or PNG files up to 10 MB are allowed.',
            'prescriptions.*.mimes' => 'Only PDF, JPG or PNG files up to 10 MB are allowed.',
            'prescriptions.*.max' => 'Only PDF, JPG or PNG files up to 10 MB are allowed.',
            'prescriptions.*.uploaded' => 'Only PDF, JPG or PNG files up to 10 MB are allowed.',
            'agree.accepted' => 'Please confirm to continue.',
        ];
    }
}
