<?php

namespace App\Http\Requests\Admin;

use App\Models\AirAmbulanceService;
use App\Models\AirAmbulanceSetting;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * POST /api/admin/air-ambulance/{list}        list = services | benefits | steps
 * PUT  /api/admin/air-ambulance/{list}/{id}   shudhu je field pathabe
 *
 * services : icon, title, text, features (array ba JSON lekha), is_active
 * benefits : icon, title, text, is_active
 * steps    : title, text, is_active
 */
class AirItemRequest extends FormRequest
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
        foreach (['icon', 'title', 'text'] as $key) {
            if ($this->exists($key) && is_string($this->input($key))) {
                $v = trim($this->input($key));
                $data[$key] = $key === 'text' ? $v : preg_replace('/\s+/u', ' ', $v);
            }
        }

        if ($this->exists('features')) {
            $v = $this->input('features');
            if ($v === null || $v === '') {
                $v = [];
            } elseif (is_string($v)) {
                $decoded = json_decode($v, true);
                $v = is_array($decoded) ? $decoded : $v;
            }
            if (is_array($v)) {
                $clean = [];
                foreach ($v as $item) {
                    if (! is_scalar($item)) {
                        $clean[] = $item;
                        continue;
                    }
                    $item = trim(preg_replace('/\s+/u', ' ', (string) $item));
                    if ($item !== '') {
                        $clean[] = $item;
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
        $active = ['sometimes', 'boolean'];
        $icon = ['nullable', 'string', Rule::in(AirAmbulanceSetting::ICONS)];

        if ($this->list() === 'steps') {
            return [
                'title' => array_merge($req, ['string', 'max:60']),
                'text' => ['nullable', 'string', 'max:200'],
                'is_active' => $active,
            ];
        }

        if ($this->list() === 'benefits') {
            return [
                'icon' => $icon,
                'title' => array_merge($req, ['string', 'max:50']),
                'text' => ['nullable', 'string', 'max:200'],
                'is_active' => $active,
            ];
        }

        return [
            'icon' => $icon,
            'title' => array_merge($req, ['string', 'max:50']),
            'text' => ['nullable', 'string', 'max:250'],
            'features' => ['sometimes', 'array', 'max:'.AirAmbulanceService::MAX_FEATURES],
            'features.*' => ['string', 'max:60'],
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
            'features.max' => 'You can add up to '.AirAmbulanceService::MAX_FEATURES.' points.',
            'features.*.max' => 'Each point can be up to 60 characters.',
        ];
    }
}
