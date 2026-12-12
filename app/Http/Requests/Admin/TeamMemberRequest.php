<?php

namespace App\Http\Requests\Admin;

use App\Models\TeamMember;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * POST /api/admin/team/members              (notun, form-data)
 * PUT  /api/admin/team/members/{member}     (POST + _method=PUT, shudhu je field pathabe sheta bodlay)
 *
 * type, name, role, department_id, city, bio, quote,
 * languages ("Bangla, English" comma diye), email, linkedin, photo, remove_photo, is_active
 */
class TeamMemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    private function isCreate(): bool
    {
        return $this->isMethod('post');
    }

    protected function prepareForValidation(): void
    {
        $data = [];
        foreach (['name', 'role', 'city', 'bio', 'quote', 'email', 'linkedin'] as $key) {
            if ($this->has($key)) {
                $v = $this->input($key);
                $data[$key] = is_string($v) ? trim($v) : $v;
            }
        }

        // "Bangla, English" -> ["Bangla", "English"]
        if ($this->has('languages')) {
            $raw = $this->input('languages');
            $list = is_array($raw) ? $raw : explode(',', (string) $raw);
            $clean = [];
            foreach ($list as $l) {
                $l = trim((string) $l);
                if ($l !== '' && ! in_array(mb_strtolower($l), array_map('mb_strtolower', $clean), true)) {
                    $clean[] = $l;
                }
            }
            $data['languages'] = $clean;
        }

        if ($this->has('department_id') && $this->input('department_id') === '') {
            $data['department_id'] = null;
        }

        $this->merge($data);
    }

    public function rules(): array
    {
        $req = $this->isCreate() ? ['required'] : ['sometimes', 'required'];
        $opt = $this->isCreate() ? ['nullable'] : ['sometimes', 'nullable'];

        return [
            'type' => [...$req, Rule::in(TeamMember::TYPES)],
            'name' => [...$req, 'string', 'max:80'],
            'role' => [...$req, 'string', 'max:100'],
            'department_id' => [...$opt, 'integer', 'exists:team_departments,id'],
            'city' => [...$opt, 'string', 'max:80'],
            'bio' => [...$opt, 'string', 'max:600'],
            'quote' => [...$opt, 'string', 'max:250'],
            'languages' => [...$opt, 'array', 'max:'.TeamMember::MAX_LANGUAGES],
            'languages.*' => ['string', 'max:30'],
            'email' => [...$opt, 'email', 'max:120'],
            'linkedin' => [...$opt, 'url', 'regex:#^https?://#i', 'max:255'],
            'photo' => ['sometimes', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:'.TeamMember::MAX_IMAGE_KB,
                'dimensions:min_width='.TeamMember::MIN_IMAGE_SIZE.',min_height='.TeamMember::MIN_IMAGE_SIZE.',max_width=5000,max_height=5000'],
            'remove_photo' => ['sometimes', 'boolean'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'type.in' => 'Choose leader or team member.',
            'name.required' => 'Write the name.',
            'role.required' => 'Write the job title, like "Patient Coordinator".',
            'department_id.exists' => 'This department no longer exists. Choose another one.',
            'bio.max' => 'The bio can be up to 600 characters.',
            'quote.max' => 'The quote can be up to 250 characters.',
            'languages.max' => 'Add up to '.TeamMember::MAX_LANGUAGES.' languages.',
            'languages.*.max' => 'Each language can be up to 30 characters.',
            'email.email' => 'Write a correct email, like name@example.com.',
            'linkedin.url' => 'Paste the full LinkedIn link, starting with https://',
            'linkedin.regex' => 'Paste the full LinkedIn link, starting with https://',
            'photo.mimes' => 'Use a JPG, PNG or WEBP photo.',
            'photo.max' => 'The photo must be '.(TeamMember::MAX_IMAGE_KB / 1024).' MB or smaller.',
            'photo.dimensions' => 'The photo must be at least '.TeamMember::MIN_IMAGE_SIZE.' x '.TeamMember::MIN_IMAGE_SIZE.' pixels.',
            'photo.uploaded' => 'The photo could not be uploaded. It may be bigger than the server allows.',
        ];
    }
}
