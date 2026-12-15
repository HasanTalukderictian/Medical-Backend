<?php

namespace App\Http\Requests;

use App\Models\CareerApplication;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * WEBSITE: POST /api/career/applications  (login lage na, FormData)
 * job_id (khali = general CV), full_name, email, phone, experience, cover_letter, resume (file)
 * experience "entry" na hole: current_company, designation, notice_period lagbe
 * "cr_trap" = lukano field (bot dhorar jonno)
 */
class StoreCareerApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $data = [];
        foreach (['full_name', 'email', 'phone', 'current_company', 'designation'] as $key) {
            if ($this->has($key) && is_string($this->input($key))) {
                $data[$key] = trim(preg_replace('/\s+/u', ' ', $this->input($key)));
            }
        }
        if ($this->has('cover_letter') && is_string($this->input('cover_letter'))) {
            $data['cover_letter'] = trim($this->input('cover_letter'));
        }
        $this->merge($data);
    }

    public function rules(): array
    {
        $experienced = ['nullable', Rule::requiredIf(function () {
            $exp = $this->input('experience');

            return $exp !== null && $exp !== '' && $exp !== 'entry';
        })];

        return [
            'job_id' => ['nullable', 'integer'],
            'full_name' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email', 'max:120'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^\+?[0-9][0-9\s-]{6,24}$/'],
            'experience' => ['required', Rule::in(CareerApplication::EXPERIENCE)],
            'current_company' => array_merge($experienced, ['string', 'max:100']),
            'designation' => array_merge($experienced, ['string', 'max:80']),
            'notice_period' => array_merge($experienced, [Rule::in(CareerApplication::NOTICE)]),
            'cover_letter' => ['nullable', 'string', 'max:'.CareerApplication::COVER_MAX],
            'resume' => ['required', 'file', 'mimes:'.implode(',', CareerApplication::CV_TYPES), 'max:'.CareerApplication::CV_MAX_KB],
        ];
    }

    public function messages(): array
    {
        $mb = (int) (CareerApplication::CV_MAX_KB / 1024);

        return [
            'full_name.required' => 'Please enter your full name.',
            'full_name.max' => 'The name is too long.',
            'email.required' => 'Please enter a valid email.',
            'email.email' => 'Please enter a valid email.',
            'phone.required' => 'Please enter a valid phone number.',
            'phone.regex' => 'Please enter a valid phone number.',
            'phone.max' => 'Please enter a valid phone number.',
            'experience.required' => 'Please select your experience.',
            'experience.in' => 'Please select your experience.',
            'current_company.required' => 'Please enter your company name.',
            'designation.required' => 'Please enter your designation.',
            'notice_period.required' => 'Please select your notice period.',
            'notice_period.in' => 'Please select your notice period.',
            'cover_letter.max' => 'Please keep the cover letter under '.CareerApplication::COVER_MAX.' characters.',
            'resume.required' => 'Please attach your CV/resume.',
            'resume.file' => 'Please attach your CV/resume.',
            'resume.uploaded' => 'The CV could not be uploaded. Max size is '.$mb.'MB.',
            'resume.mimes' => 'Please upload a PDF or Word document (.pdf, .doc, .docx).',
            'resume.max' => 'File is too large. Max size is '.$mb.'MB.',
        ];
    }
}
