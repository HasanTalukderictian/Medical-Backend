<?php

namespace App\Http\Requests\Admin;

use App\Models\SisterConcern;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

/**
 * POST /api/admin/sister-concerns/companies              (multipart)
 * PUT  /api/admin/sister-concerns/companies/{concern}    (chobi thakle POST + _method=PUT)
 *
 * name, short, url, is_internal, domain, category, subtitle, color, tagline, text,
 * services (ek line e ekta, ba services[]), logo, image, remove_logo, remove_image,
 * is_group_head, is_active
 */
class SisterConcernRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $data = [];
        foreach (['name', 'url', 'domain', 'category', 'subtitle', 'tagline', 'text'] as $key) {
            if ($this->has($key)) {
                $data[$key] = trim((string) $this->input($key));
            }
        }
        if ($this->has('short')) {
            $data['short'] = mb_strtoupper(trim((string) $this->input('short')));
        }
        if ($this->has('color')) {
            $data['color'] = strtolower(trim((string) $this->input('color')));
        }
        // "https://www.site.com/" na likhe "www.site.com" likhle domain hishebe thik kori
        if (isset($data['domain'])) {
            $data['domain'] = preg_replace('#^https?://#i', '', $data['domain']);
            $data['domain'] = rtrim(preg_replace('/^www\./i', '', $data['domain']), '/');
        }

        // services: "a\nb\nc" ba ["a","b"] -> faka/duplicate bad
        if ($this->exists('services')) {
            $raw = $this->input('services');
            $list = is_array($raw) ? $raw : preg_split('/\R/', (string) $raw);
            $clean = [];
            $seen = [];
            foreach ($list ?: [] as $s) {
                $s = trim((string) $s);
                $k = mb_strtolower($s);
                if ($s !== '' && ! isset($seen[$k])) {
                    $seen[$k] = true;
                    $clean[] = $s;
                }
            }
            $data['services'] = $clean;
        }

        $this->merge($data);
    }

    public function rules(): array
    {
        $req = $this->isMethod('post') ? ['required'] : ['sometimes', 'required'];

        return [
            'name' => array_merge($req, ['string', 'max:80']),
            'short' => ['sometimes', 'nullable', 'string', 'max:4', 'regex:/^[A-Z0-9]+$/u'],
            'is_internal' => ['sometimes', 'boolean'],
            'url' => ['sometimes', 'nullable', 'string', 'max:255'],
            'domain' => ['sometimes', 'nullable', 'string', 'max:80', 'regex:/^[a-z0-9.-]+\.[a-z]{2,}(\/[^\s]*)?$/i'],
            'category' => array_merge($req, ['string', 'max:60']),
            'subtitle' => ['sometimes', 'nullable', 'string', 'max:40'],
            'color' => ['sometimes', 'required', 'regex:/^#[0-9a-f]{6}$/'],
            'tagline' => ['sometimes', 'nullable', 'string', 'max:120'],
            'text' => array_merge($req, ['string', 'max:400']),
            'services' => ['sometimes', 'array', 'max:'.SisterConcern::MAX_SERVICES],
            'services.*' => ['string', 'max:60'],

            'logo' => ['sometimes', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:'.SisterConcern::LOGO_MAX_KB,
                'dimensions:min_width='.SisterConcern::LOGO_MIN_SIZE.',min_height='.SisterConcern::LOGO_MIN_SIZE.',max_width=4000,max_height=4000'],
            'image' => ['sometimes', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:'.SisterConcern::IMAGE_MAX_KB,
                'dimensions:min_width='.SisterConcern::IMAGE_MIN_WIDTH.',min_height='.SisterConcern::IMAGE_MIN_HEIGHT.',max_width=6000,max_height=6000'],
            'remove_logo' => ['sometimes', 'boolean'],
            'remove_image' => ['sometimes', 'boolean'],

            'is_group_head' => ['sometimes', 'boolean'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    /** Link check: nijer page hole "/..." ar bahirer website hole "https://..." */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v) {
            if ($v->errors()->has('url') || $v->errors()->has('is_internal')) {
                return;
            }
            $concern = $this->route('concern');

            $internal = $this->has('is_internal')
                ? $this->boolean('is_internal')
                : ($concern instanceof SisterConcern ? (bool) $concern->is_internal : false);

            // url pathano na hole (update e) ager ta check kori, jate "nijer page" bodlale bhul link na thake
            $url = $this->has('url')
                ? (string) $this->input('url')
                : ($concern instanceof SisterConcern ? (string) $concern->url : '');

            if ($url === '') {
                if ($internal) {
                    $v->errors()->add('url', 'Write the page link on this website, like / or /services.');
                }
                return;
            }

            if ($internal && ! preg_match(SisterConcern::INTERNAL_URL_REGEX, $url)) {
                $v->errors()->add('url', 'A page on this website starts with /, like / or /services.');
            }
            if (! $internal && ! preg_match(SisterConcern::EXTERNAL_URL_REGEX, $url)) {
                $v->errors()->add('url', 'Write the full website link, starting with https://');
            }
        });
    }

    public function messages(): array
    {
        $logoKb = SisterConcern::LOGO_MAX_KB;
        $imgMb = SisterConcern::IMAGE_MAX_KB / 1024;
        $logoPx = SisterConcern::LOGO_MIN_SIZE;
        $w = SisterConcern::IMAGE_MIN_WIDTH;
        $h = SisterConcern::IMAGE_MIN_HEIGHT;

        return [
            'name.required' => 'Write the company name.',
            'name.max' => 'The name can be up to 80 characters.',
            'short.max' => 'Use up to 4 letters, like AH.',
            'short.regex' => 'Use only letters and numbers, like AH.',
            'domain.regex' => 'Write the website name only, like example.com.',
            'category.required' => 'Write what the company does, like "Travel & Holidays".',
            'color.required' => 'Choose a colour.',
            'color.regex' => 'Choose a colour like #00924c.',
            'text.required' => 'Write a few lines about the company.',
            'text.max' => 'The text can be up to 400 characters.',
            'services.max' => 'You can add up to '.SisterConcern::MAX_SERVICES.' services.',
            'services.*.max' => 'Each service can be up to 60 characters.',

            'logo.image' => 'Use a JPG, PNG or WEBP logo.',
            'logo.mimes' => 'Use a JPG, PNG or WEBP logo.',
            'logo.max' => "The logo must be {$logoKb} KB or smaller.",
            'logo.dimensions' => "The logo must be at least {$logoPx} x {$logoPx} pixels.",
            'logo.uploaded' => 'The logo could not be uploaded. It may be bigger than the server allows.',
            'image.image' => 'Use a JPG, PNG or WEBP photo.',
            'image.mimes' => 'Use a JPG, PNG or WEBP photo.',
            'image.max' => "The photo must be {$imgMb} MB or smaller.",
            'image.dimensions' => "The photo must be at least {$w} x {$h} pixels.",
            'image.uploaded' => 'The photo could not be uploaded. It may be bigger than the server allows.',
        ];
    }
}
