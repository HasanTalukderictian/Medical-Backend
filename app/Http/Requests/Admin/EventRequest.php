<?php

namespace App\Http\Requests\Admin;

use App\Models\Event;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/**
 * POST /api/admin/events          notun event (dorkari field lagbei)
 * PUT  /api/admin/events/{event}  edit (show/hide er jonno shudhu is_active pathano jay)
 * Picture: image (file), remove_image=1 = picture muche dao
 * agenda: protiti line ekta point (string) ba agenda[] (array)
 */
class EventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // route er 'permission:media' check kore
    }

    protected function prepareForValidation(): void
    {
        $data = [];
        foreach (['title', 'type', 'mode', 'location', 'city', 'host', 'fee', 'link'] as $key) {
            if ($this->exists($key) && is_string($this->input($key))) {
                $data[$key] = trim(preg_replace('/\s+/u', ' ', $this->input($key)));
            }
        }
        if ($this->exists('description') && is_string($this->input('description'))) {
            $data['description'] = trim(preg_replace("/\n{3,}/", "\n\n", str_replace("\r", '', $this->input('description'))));
        }

        // agenda: textarea er lekha -> list
        if ($this->exists('agenda')) {
            $raw = $this->input('agenda');
            $lines = is_array($raw) ? $raw : preg_split('/\r\n|\r|\n/', (string) $raw);
            $data['agenda'] = array_values(array_filter(array_map(function ($line) {
                return trim(preg_replace('/\s+/u', ' ', (string) $line));
            }, $lines), function ($line) {
                return $line !== '';
            }));
        }
        $this->merge($data);
    }

    public function rules(): array
    {
        $must = $this->isMethod('post') ? ['required'] : ['sometimes', 'required'];

        return [
            'title' => array_merge($must, ['string', 'max:120']),
            'type' => array_merge($must, ['string', Rule::in(Event::TYPES)]),
            'mode' => array_merge($must, ['string', Rule::in(Event::MODES)]),
            'start_at' => array_merge($must, ['date']),
            'end_at' => array_merge($must, ['date', 'after_or_equal:start_at']),
            'location' => array_merge($must, ['string', 'max:150']),
            'description' => array_merge($must, ['string', 'max:600']),
            'city' => ['nullable', 'string', 'max:60'],
            'host' => ['nullable', 'string', 'max:80'],
            'fee' => ['nullable', 'string', 'max:40'],
            'seats' => ['nullable', 'integer', 'min:1', 'max:1000000'],
            'booked' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            'attended' => ['nullable', 'integer', 'min:0', 'max:10000000'],
            'link' => ['nullable', 'url', 'max:255'],
            'agenda' => ['sometimes', 'array', 'max:'.Event::AGENDA_MAX],
            'agenda.*' => ['string', 'max:'.Event::AGENDA_LENGTH],
            'is_active' => ['sometimes', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:'.Event::IMAGE_MAX_KB],
            'remove_image' => ['sometimes', 'boolean'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v) {
            $seats = $this->input('seats');
            $booked = $this->input('booked');
            if (is_numeric($seats) && is_numeric($booked) && (int) $booked > (int) $seats) {
                $v->errors()->add('booked', 'Booked seats cannot be more than the total seats.');
            }
        });
    }

    public function messages(): array
    {
        $mb = round(Event::IMAGE_MAX_KB / 1024, 1);

        return [
            'title.required' => 'Please write the event name.',
            'title.max' => 'The event name can be up to 120 characters.',
            'type.required' => 'Please choose the event type.',
            'type.in' => 'Please choose an event type from the list.',
            'mode.required' => 'Choose In-person or Online.',
            'mode.in' => 'Choose In-person or Online.',
            'start_at.required' => 'Please choose when the event starts.',
            'start_at.date' => 'Please choose a valid start date and time.',
            'end_at.required' => 'Please choose when the event ends.',
            'end_at.date' => 'Please choose a valid end date and time.',
            'end_at.after_or_equal' => 'The event must end after it starts.',
            'location.required' => 'Please write the venue (or "Live on Zoom" for online).',
            'location.max' => 'The venue can be up to 150 characters.',
            'description.required' => 'Please write a short description.',
            'description.max' => 'The description can be up to 600 characters.',
            'city.max' => 'The city name can be up to 60 characters.',
            'host.max' => 'The host name can be up to 80 characters.',
            'fee.max' => 'The fee can be up to 40 characters.',
            'seats.integer' => 'Total seats must be a number.',
            'seats.min' => 'Total seats must be at least 1.',
            'booked.integer' => 'Booked seats must be a number.',
            'attended.integer' => 'People joined must be a number.',
            'link.url' => 'Write the full link, starting with https://',
            'agenda.max' => 'You can add up to '.Event::AGENDA_MAX.' points.',
            'agenda.*.max' => 'Each point can be up to '.Event::AGENDA_LENGTH.' characters.',
            'image.image' => 'Please choose a picture file.',
            'image.mimes' => 'The picture must be JPG, PNG or WebP.',
            'image.max' => 'The picture can be up to '.$mb.'MB.',
            'image.uploaded' => 'The picture could not be uploaded. Try a smaller file (up to '.$mb.'MB).',
        ];
    }
}
