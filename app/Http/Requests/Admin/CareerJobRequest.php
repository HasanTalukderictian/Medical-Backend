<?php

namespace App\Http\Requests\Admin;

use App\Models\CareerJob;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * POST /api/admin/career/jobs        (notun job: title, department, location, type lagbei)
 * PUT  /api/admin/career/jobs/{id}   (je field pathabe shudhu oi gula bodlay; on/off er jonno shudhu is_active)
 */
class CareerJobRequest extends FormRequest
{
    public const TEXT = ['title', 'department', 'location', 'type', 'experience', 'salary', 'start_time', 'end_time', 'deadline', 'summary', 'overview', 'vacancy'];

    public function authorize(): bool
    {
        return true; // route er 'permission:career' check kore
    }

    protected function prepareForValidation(): void
    {
        $data = [];
        foreach (self::TEXT as $key) {
            if ($this->exists($key)) {
                $v = $this->input($key);
                if (is_string($v)) {
                    $v = $key === 'overview' ? trim($v) : trim(preg_replace('/\s+/u', ' ', $v));
                }
                $data[$key] = $v;
            }
        }
        foreach (array_keys(CareerJob::LISTS) as $key) {
            if ($this->exists($key)) {
                $data[$key] = UpdateCareerSettingsRequest::cleanList($this->input($key));
            }
        }
        $this->merge($data);
    }

    public function rules(): array
    {
        $isNew = $this->isMethod('post');
        $must = $isNew ? ['required'] : ['sometimes', 'required'];

        $rules = [
            'title' => array_merge($must, ['string', 'max:120']),
            'department' => array_merge($must, ['string', 'max:60']),
            'location' => array_merge($must, ['string', 'max:80']),
            'type' => array_merge($must, ['string', Rule::in(CareerJob::TYPES)]),
            'experience' => ['nullable', 'string', 'max:40'],
            'salary' => ['nullable', 'string', 'max:60'],
            'vacancy' => ['nullable', 'integer', 'min:1', 'max:999'],
            'start_time' => ['nullable', 'string', 'max:20'],
            'end_time' => ['nullable', 'string', 'max:20'],
            'deadline' => ['nullable', 'date_format:Y-m-d'],
            'summary' => ['nullable', 'string', 'max:300'],
            'overview' => ['nullable', 'string', 'max:3000'],
            'is_urgent' => ['sometimes', 'boolean'],
            'is_active' => ['sometimes', 'boolean'],
        ];
        foreach (CareerJob::LISTS as $key => $limit) {
            $rules[$key] = ['sometimes', 'array', 'max:'.$limit[0]];
            $rules[$key.'.*'] = ['string', 'max:'.$limit[1]];
        }

        return $rules;
    }

    public function messages(): array
    {
        $out = [
            'title.required' => 'Please write the job title.',
            'department.required' => 'Please write the department.',
            'location.required' => 'Please write the location.',
            'type.required' => 'Please choose the job type.',
            'type.in' => 'Please choose a job type from the list.',
            'vacancy.integer' => 'Vacancy must be a number.',
            'vacancy.min' => 'Vacancy must be at least 1.',
            'deadline.date_format' => 'Please pick a valid date.',
        ];
        foreach (CareerJob::LISTS as $key => $limit) {
            $out[$key.'.max'] = 'You can add up to '.$limit[0].' lines.';
            $out[$key.'.*.max'] = 'Each line can be up to '.$limit[1].' characters.';
        }

        return $out;
    }
}
