<?php

namespace App\Http\Requests\Admin;

use App\Http\Controllers\Api\Admin\MedicineItemController;
use App\Models\MedicineSetting;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * POST /api/admin/medicine/{list}        list = pillars | steps | categories
 * PUT  /api/admin/medicine/{list}/{id}   shudhu je field pathabe
 * icon, title, text, is_active
 */
class MedicineItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $data = [];
        foreach (['icon', 'title', 'text'] as $key) {
            if ($this->exists($key) && is_string($this->input($key))) {
                $v = trim($this->input($key));
                $data[$key] = $key === 'text' ? $v : preg_replace('/\s+/u', ' ', $v);
            }
        }
        $this->merge($data);
    }

    public function rules(): array
    {
        $model = MedicineItemController::LISTS[(string) $this->route('list')];
        $req = $this->isMethod('post') ? ['required'] : ['sometimes', 'required'];

        return [
            'icon' => ['nullable', 'string', Rule::in(MedicineSetting::ICONS)],
            'title' => array_merge($req, ['string', 'max:'.$model::TITLE_MAX]),
            'text' => ['nullable', 'string', 'max:'.$model::TEXT_MAX],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Write a title.',
            'title.max' => 'The title is too long.',
            'text.max' => 'The text is too long.',
            'icon.in' => 'Choose an icon from the list.',
        ];
    }
}
