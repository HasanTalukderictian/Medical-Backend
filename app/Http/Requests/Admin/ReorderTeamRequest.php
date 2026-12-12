<?php

namespace App\Http\Requests\Admin;

use App\Models\TeamMember;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * POST /api/admin/team/members/reorder       ids[] + type (leader | member)
 * POST /api/admin/team/departments/reorder   ids[]
 * POST /api/admin/team/values/reorder        ids[]
 * Shob item er id dite hobe (controller check kore).
 */
class ReorderTeamRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['required', 'integer', 'distinct'],
            'type' => ['sometimes', Rule::in(TeamMember::TYPES)],
        ];
    }
}
