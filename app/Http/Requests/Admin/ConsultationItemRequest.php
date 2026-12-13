<?php

namespace App\Http\Requests\Admin;

use App\Models\ConsultationSetting;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * POST /api/admin/medical-consultation/{list}        list = highlights | offers | faqs
 * PUT  /api/admin/medical-consultation/{list}/{id}   shudhu je field pathabe
 *
 * highlights, offers : icon, title, text, is_active
 * faqs               : question, answer, is_active
 */
class ConsultationItemRequest extends FormRequest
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
        $this->merge($data);
    }

    public function rules(): array
    {
        $req = $this->isMethod('post') ? ['required'] : ['sometimes', 'required'];
        $active = ['sometimes', 'boolean'];

        if ($this->list() === 'faqs') {
            return [
                'question' => array_merge($req, ['string', 'max:200']),
                'answer' => array_merge($req, ['string', 'max:1000']),
                'is_active' => $active,
            ];
        }

        $isHighlight = $this->list() === 'highlights';

        return [
            'icon' => ['nullable', 'string', Rule::in(ConsultationSetting::ICONS)],
            'title' => array_merge($req, ['string', 'max:'.($isHighlight ? 40 : 60)]),
            'text' => ['nullable', 'string', 'max:'.($isHighlight ? 160 : 250)],
            'is_active' => $active,
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Write a title.',
            'title.max' => 'The title is too long.',
            'text.max' => 'The text is too long.',
            'icon.in' => 'Choose an icon from the list.',
            'question.required' => 'Write the question.',
            'question.max' => 'The question can be up to 200 characters.',
            'answer.required' => 'Write the answer.',
            'answer.max' => 'The answer can be up to 1000 characters.',
        ];
    }
}
