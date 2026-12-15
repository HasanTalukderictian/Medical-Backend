<?php

namespace App\Http\Requests;

use App\Models\ContactMessage;
use App\Models\ContactSetting;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * WEBSITE: POST /api/contact/messages  (login lage na)
 * name, phone, email, subject (= website er "Service"), message
 * "ct_trap" = lukano field (bot dhorar jonno). Manush eta puron kore na.
 */
class StoreContactMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $data = [];
        foreach (['name', 'phone', 'email', 'subject'] as $key) {
            if ($this->has($key) && is_string($this->input($key))) {
                $data[$key] = trim(preg_replace('/\s+/u', ' ', $this->input($key)));
            }
        }
        if ($this->has('message') && is_string($this->input('message'))) {
            $data['message'] = trim($this->input('message'));
        }
        $this->merge($data);
    }

    public function rules(): array
    {
        // Admin e service er list thakle shudhu oi gula chole
        $subjects = array_values(array_filter((array) ContactSetting::current()->services));
        $subjectRule = ['nullable', 'string', 'max:60'];
        if ($subjects) {
            $subjectRule[] = Rule::in($subjects);
        }

        return [
            'name' => ['required', 'string', 'max:80'],
            'phone' => ['required', 'string', 'max:30', 'regex:'.ContactSetting::PHONE_REGEX],
            'email' => ['nullable', 'email', 'max:120'],
            'subject' => $subjectRule,
            'message' => ['required', 'string', 'min:'.ContactMessage::MESSAGE_MIN, 'max:'.ContactMessage::MESSAGE_MAX],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Please enter your name',
            'name.max' => 'The name is too long.',
            'phone.required' => 'Please enter a valid phone number',
            'phone.regex' => 'Please enter a valid phone number',
            'phone.max' => 'Please enter a valid phone number',
            'email.email' => 'Please enter a valid email',
            'email.max' => 'Please enter a valid email',
            'subject.in' => 'Please select a service from the list',
            'subject.max' => 'Please select a service from the list',
            'message.required' => 'Please write at least '.ContactMessage::MESSAGE_MIN.' characters',
            'message.min' => 'Please write at least '.ContactMessage::MESSAGE_MIN.' characters',
            'message.max' => 'Please keep it under '.ContactMessage::MESSAGE_MAX.' characters.',
        ];
    }
}
