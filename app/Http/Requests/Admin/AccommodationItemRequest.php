<?php

namespace App\Http\Requests\Admin;

use App\Models\AccommodationSetting;
use App\Models\AccommodationStay;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/**
 * POST /api/admin/medical-accommodation/{list}        list = stays | features | faqs
 * PUT  /api/admin/medical-accommodation/{list}/{id}   shudhu je field pathabe
 *
 * stays    : icon, title, text, features (array ba JSON lekha), is_active
 * features : icon, title, text, is_active
 * faqs     : question, answer, is_active
 */
class AccommodationItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    private function list(): string
    {
        return (string) $this->route('list');
    }

    protected function prepareForValidation(): void
    {
        $data = [];
        foreach (['icon', 'title', 'text', 'question', 'answer'] as $key) {
            if ($this->exists($key) && is_string($this->input($key))) {
                $v = trim($this->input($key));
                $data[$key] = in_array($key, ['text', 'answer'], true) ? $v : preg_replace('/\s+/u', ' ', $v);
            }
        }

        if ($this->list() === 'stays' && $this->exists('features')) {
            $v = $this->input('features');
            if ($v === null || $v === '') {
                $v = [];
            } elseif (is_string($v)) {
                $decoded = json_decode($v, true);
                $v = is_array($decoded) ? $decoded : $v;
            }
            if (is_array($v)) {
                $clean = [];
                foreach ($v as $f) {
                    if ($f === null) {
                        continue;
                    }
                    if (! is_scalar($f)) {
                        $clean[] = $f;
                        continue;
                    }
                    $f = trim(preg_replace('/\s+/u', ' ', (string) $f));
                    if ($f !== '') {
                        $clean[] = $f;
                    }
                }
                $v = $clean;
            }
            $data['features'] = $v;
        }

        $this->merge($data);
    }

    public function rules(): array
    {
        $req = $this->isMethod('post') ? ['required'] : ['sometimes', 'required'];
        $icon = ['nullable', 'string', Rule::in(AccommodationSetting::ICONS)];
        $active = ['sometimes', 'boolean'];

        switch ($this->list()) {
            case 'stays':
                return [
                    'icon' => $icon,
                    'title' => array_merge($req, ['string', 'max:60']),
                    'text' => ['nullable', 'string', 'max:250'],
                    'features' => ['sometimes', 'array', 'max:'.AccommodationStay::MAX_FEATURES],
                    'features.*' => ['string', 'max:50'],
                    'is_active' => $active,
                ];
            case 'features':
                return [
                    'icon' => $icon,
                    'title' => array_merge($req, ['string', 'max:50']),
                    'text' => ['nullable', 'string', 'max:200'],
                    'is_active' => $active,
                ];
            default: // faqs
                return [
                    'question' => array_merge($req, ['string', 'max:200']),
                    'answer' => array_merge($req, ['string', 'max:1000']),
                    'is_active' => $active,
                ];
        }
    }

    /** Stay er naam form e "Stay Type" hisebe jay, tai eki naam dui bar na */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v) {
            if ($this->list() !== 'stays' || $v->errors()->has('title') || ! $this->filled('title')) {
                return;
            }
            $ignore = $this->route('id') ? (int) $this->route('id') : null;
            if (AccommodationStay::titleTaken((string) $this->input('title'), $ignore)) {
                $v->errors()->add('title', 'A stay option with this name already exists.');
            }
        });
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Write a title.',
            'title.max' => 'The title is too long.',
            'icon.in' => 'Choose an icon from the list.',
            'features.max' => 'You can add up to '.AccommodationStay::MAX_FEATURES.' points.',
            'features.*.max' => 'Each point can be up to 50 characters.',
            'question.required' => 'Write the question.',
            'answer.required' => 'Write the answer.',
            'answer.max' => 'The answer can be up to 1000 characters.',
        ];
    }
}
