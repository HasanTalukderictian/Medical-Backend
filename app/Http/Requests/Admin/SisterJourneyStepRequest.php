<?php

namespace App\Http\Requests\Admin;

use App\Models\SisterSetting;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * POST /api/admin/sister-concerns/journey          icon, title, by_text, text, is_active
 * PUT  /api/admin/sister-concerns/journey/{step}   shudhu je field pathabe
 */
class SisterJourneyStepRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $data = [];
        foreach (['title', 'by_text', 'text'] as $key) {
            if ($this->has($key)) {
                $data[$key] = trim((string) $this->input($key));
            }
        }
        $this->merge($data);
    }

    public function rules(): array
    {
        $req = $this->isMethod('post') ? ['required'] : ['sometimes', 'required'];

        return [
            'icon' => array_merge($req, [Rule::in(SisterSetting::ICONS)]),
            'title' => array_merge($req, ['string', 'max:60']),
            'by_text' => ['sometimes', 'nullable', 'string', 'max:80'],
            'text' => array_merge($req, ['string', 'max:160']),
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'icon.required' => 'Choose an icon.',
            'icon.in' => 'Choose one of the icons.',
            'title.required' => 'Write the step name, like "Treatment plan".',
            'by_text.max' => 'Keep the company names under 80 characters.',
            'text.required' => 'Write one short line about this step.',
            'text.max' => 'The text can be up to 160 characters.',
        ];
    }
}
