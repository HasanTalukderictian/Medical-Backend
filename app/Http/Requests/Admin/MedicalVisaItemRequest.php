<?php

namespace App\Http\Requests\Admin;

use App\Models\VisaCountry;
use App\Models\VisaService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * POST /api/admin/medical-visa/{type}        (notun: dorkari field lagbei)
 * PUT  /api/admin/medical-visa/{type}/{id}   (je field pathabe shudhu oi gula; on/off er jonno shudhu is_active)
 * {type} = countries | services | steps
 *   countries: name, hospitals, docs (JSON [{text, opt}])
 *   services:  icon, title, text
 *   steps:     title, text
 */
class MedicalVisaItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // route er 'permission:non_medical_services' check kore
    }

    protected function prepareForValidation(): void
    {
        $data = [];
        foreach (['name', 'hospitals', 'icon', 'title', 'text'] as $key) {
            if ($this->exists($key) && is_string($this->input($key))) {
                $data[$key] = trim(preg_replace('/\s+/u', ' ', $this->input($key)));
            }
        }
        if ($this->exists('docs')) {
            $data['docs'] = self::cleanDocs($this->input('docs'));
        }
        $this->merge($data);
    }

    public function rules(): array
    {
        $must = $this->isMethod('post') ? ['required'] : ['sometimes', 'required'];
        $rules = ['is_active' => ['sometimes', 'boolean']];

        switch ($this->route('type')) {
            case 'countries':
                $rules['name'] = array_merge($must, ['string', 'max:60']);
                $rules['hospitals'] = ['nullable', 'string', 'max:200'];
                $rules['docs'] = array_merge($must, ['array', 'min:1', 'max:'.VisaCountry::DOCS_MAX]);
                $rules['docs.*'] = ['array'];
                $rules['docs.*.text'] = ['required', 'string', 'max:'.VisaCountry::DOC_LENGTH];
                $rules['docs.*.opt'] = ['boolean'];
                break;
            case 'services':
                $rules['icon'] = array_merge($must, [Rule::in(VisaService::ICONS)]);
                $rules['title'] = array_merge($must, ['string', 'max:60']);
                $rules['text'] = ['nullable', 'string', 'max:200'];
                break;
            default: // steps
                $rules['title'] = array_merge($must, ['string', 'max:60']);
                $rules['text'] = ['nullable', 'string', 'max:200'];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Please write the country name.',
            'name.max' => 'The country name can be up to 60 characters.',
            'hospitals.max' => 'The hospital names can be up to 200 characters.',
            'docs.required' => 'Please add at least one document.',
            'docs.min' => 'Please add at least one document.',
            'docs.array' => 'The document list is not valid. Please try again.',
            'docs.max' => 'You can add up to '.VisaCountry::DOCS_MAX.' documents.',
            'docs.*.text.required' => 'A document line is empty.',
            'docs.*.text.max' => 'Each document can be up to '.VisaCountry::DOC_LENGTH.' characters.',
            'icon.required' => 'Please choose an icon.',
            'icon.in' => 'Please choose an icon from the list.',
            'title.required' => 'Please write the heading.',
            'title.max' => 'The heading can be up to 60 characters.',
            'text.max' => 'The short text can be up to 200 characters.',
        ];
    }

    /** JSON lekha / array -> [{text, opt}] (khali line bad) */
    public static function cleanDocs($v)
    {
        if ($v === null || $v === '') {
            return [];
        }
        if (is_string($v)) {
            $decoded = json_decode($v, true);
            $v = is_array($decoded) ? $decoded : $v; // bhul JSON hole "array" rule error dibe
        }
        if (! is_array($v)) {
            return $v;
        }
        $clean = [];
        foreach ($v as $doc) {
            if (is_string($doc)) {
                $doc = ['text' => $doc, 'opt' => false];
            }
            if (! is_array($doc)) {
                continue;
            }
            $text = isset($doc['text']) && is_scalar($doc['text']) ? trim(preg_replace('/\s+/u', ' ', (string) $doc['text'])) : '';
            if ($text === '') {
                continue;
            }
            $opt = isset($doc['opt']) ? filter_var($doc['opt'], FILTER_VALIDATE_BOOLEAN) : false;
            $clean[] = ['text' => $text, 'opt' => $opt];
        }

        return $clean;
    }
}s
