<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/**
 * POST /api/admin/faq/questions          faq_category_id, question, answer, is_active
 * PUT  /api/admin/faq/questions/{id}     shudhu je field pathabe
 */
class FaqQuestionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $data = [];
        if ($this->exists('question') && is_string($this->input('question'))) {
            $data['question'] = trim(preg_replace('/\s+/u', ' ', $this->input('question')));
        }
        if ($this->exists('answer') && is_string($this->input('answer'))) {
            $data['answer'] = trim($this->input('answer'));
        }
        $this->merge($data);
    }

    public function rules(): array
    {
        $req = $this->isMethod('post') ? ['required'] : ['sometimes', 'required'];

        return [
            'faq_category_id' => array_merge($req, ['integer', 'exists:faq_categories,id']),
            'question' => array_merge($req, ['string', 'max:200']),
            'answer' => array_merge($req, ['string', 'max:2000']),
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'faq_category_id.required' => 'Choose a category.',
            'faq_category_id.exists' => 'This category does not exist any more. Choose another one.',
            'question.required' => 'Write the question.',
            'question.max' => 'The question can be up to 200 characters.',
            'answer.required' => 'Write the answer.',
            'answer.max' => 'The answer can be up to 2000 characters.',
        ];
    }
}
