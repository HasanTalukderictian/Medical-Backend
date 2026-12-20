<?php

namespace App\Http\Requests\Admin;

use App\Models\PickDropPage;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * PUT /api/admin/pick-drop/page  (multipart)
 * content = JSON text, hero_image = file (optional), remove_hero_image = 1 (optional)
 */
class UpdatePickDropPageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $content = $this->input('content');
        if (is_string($content)) {
            $decoded = json_decode($content, true);
            $content = is_array($decoded) ? $decoded : null;
        }
        if (is_array($content)) {
            $content = $this->trimAll($content);
        }
        $this->merge(['content' => $content]);
    }

    private function trimAll(array $a): array
    {
        foreach ($a as $k => $v) {
            if (is_string($v)) {
                $a[$k] = trim(preg_replace('/[ \t]+/', ' ', $v));
            } elseif (is_array($v)) {
                $a[$k] = $this->trimAll($v);
            }
        }

        return $a;
    }

    public function rules(): array
    {
        $L = PickDropPage::LIMITS;
        $icon = ['required', Rule::in(PickDropPage::ICONS)];

        return [
            'content' => ['required', 'array'],

            'content.hero' => ['required', 'array'],
            'content.hero.badge' => ['nullable', 'string', 'max:60'],
            'content.hero.title' => ['required', 'string', 'max:80'],
            'content.hero.highlight' => ['nullable', 'string', 'max:60'],
            'content.hero.title_end' => ['nullable', 'string', 'max:60'],
            'content.hero.text' => ['nullable', 'string', 'max:400'],
            'content.hero.points' => ['nullable', 'array', 'max:'.$L['hero_points']],
            'content.hero.points.*' => ['required', 'string', 'max:50'],

            'content.contact' => ['required', 'array'],
            'content.contact.phone' => ['nullable', 'string', 'max:30', 'regex:/^\+?[0-9\s\-()]{7,30}$/'],
            'content.contact.whatsapp' => ['nullable', 'string', 'max:30', 'regex:/^\+?[0-9\s\-()]{7,30}$/'],
            'content.contact.helpline_label' => ['nullable', 'string', 'max:40'],
            'content.contact.whatsapp_label' => ['nullable', 'string', 'max:40'],

            'content.form' => ['required', 'array'],
            'content.form.title' => ['required', 'string', 'max:60'],
            'content.form.badge' => ['nullable', 'string', 'max:60'],
            'content.form.note' => ['nullable', 'string', 'max:160'],

            'content.stats' => ['present', 'array', 'max:'.$L['stats']],
            'content.stats.*.value' => ['required', 'string', 'max:12'],
            'content.stats.*.label' => ['required', 'string', 'max:40'],
            'content.stats.*.icon' => $icon,

            'content.steps' => ['required', 'array'],
            'content.steps.label' => ['nullable', 'string', 'max:40'],
            'content.steps.title' => ['required', 'string', 'max:100'],
            'content.steps.text' => ['nullable', 'string', 'max:250'],
            'content.steps.items' => ['present', 'array', 'max:'.$L['steps']],
            'content.steps.items.*.icon' => $icon,
            'content.steps.items.*.title' => ['required', 'string', 'max:60'],
            'content.steps.items.*.text' => ['nullable', 'string', 'max:200'],

            'content.services' => ['required', 'array'],
            'content.services.label' => ['nullable', 'string', 'max:40'],
            'content.services.title' => ['required', 'string', 'max:100'],
            'content.services.text' => ['nullable', 'string', 'max:250'],
            'content.services.items' => ['present', 'array', 'max:'.$L['services']],
            'content.services.items.*.icon' => $icon,
            'content.services.items.*.title' => ['required', 'string', 'max:60'],
            'content.services.items.*.text' => ['nullable', 'string', 'max:200'],

            'content.cta' => ['required', 'array'],
            'content.cta.title' => ['required', 'string', 'max:100'],
            'content.cta.text' => ['nullable', 'string', 'max:250'],
            'content.cta.button' => ['required', 'string', 'max:40'],
            'content.cta.link_text' => ['nullable', 'string', 'max:40'],

            'content.cities' => ['required', 'array', 'min:1', 'max:'.$L['cities']],
            'content.cities.*.city' => ['required', 'string', 'max:40'],
            'content.cities.*.country' => ['nullable', 'string', 'max:40'],
            'content.cities.*.airport' => ['required', 'string', 'regex:/^[A-Za-z]{3,4}$/', 'distinct:ignore_case'],

            'content.vehicles' => ['required', 'array', 'min:1', 'max:'.$L['vehicles']],
            'content.vehicles.*.name' => ['required', 'string', 'max:40', 'distinct:ignore_case'],

            'hero_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:'.$L['image_kb']],
            'remove_hero_image' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'content.required' => 'Page content is missing.',
            'content.hero.title.required' => 'Please enter the main heading.',
            'content.contact.phone.regex' => 'Please enter a valid helpline number.',
            'content.contact.whatsapp.regex' => 'Please enter a valid WhatsApp number.',
            'content.form.title.required' => 'Please enter the form heading.',
            'content.stats.max' => 'You can add up to '.PickDropPage::LIMITS['stats'].' numbers.',
            'content.stats.*.value.required' => 'Each number needs a value.',
            'content.stats.*.label.required' => 'Each number needs a label.',
            'content.steps.title.required' => 'Please enter the "How it works" heading.',
            'content.steps.items.*.title.required' => 'Each step needs a title.',
            'content.services.title.required' => 'Please enter the "What we offer" heading.',
            'content.services.items.*.title.required' => 'Each service needs a title.',
            'content.cta.title.required' => 'Please enter the bottom box heading.',
            'content.cta.button.required' => 'Please enter the bottom box button text.',
            'content.cities.required' => 'Add at least one city.',
            'content.cities.min' => 'Add at least one city.',
            'content.cities.*.city.required' => 'Each city needs a name.',
            'content.cities.*.airport.required' => 'Each city needs an airport code.',
            'content.cities.*.airport.regex' => 'Airport code must be 3 or 4 letters (e.g. MAA).',
            'content.cities.*.airport.distinct' => 'Two cities have the same airport code.',
            'content.vehicles.required' => 'Add at least one vehicle.',
            'content.vehicles.min' => 'Add at least one vehicle.',
            'content.vehicles.*.name.required' => 'Each vehicle needs a name.',
            'content.vehicles.*.name.distinct' => 'Two vehicles have the same name.',
            'content.stats.*.icon.in' => 'Please choose an icon from the list.',
            'content.steps.items.*.icon.in' => 'Please choose an icon from the list.',
            'content.services.items.*.icon.in' => 'Please choose an icon from the list.',
            'hero_image.image' => 'The picture must be an image.',
            'hero_image.mimes' => 'The picture must be JPG, PNG or WEBP.',
            'hero_image.max' => 'The picture can be up to '.(PickDropPage::LIMITS['image_kb'] / 1024).' MB.',
        ];
    }
}
