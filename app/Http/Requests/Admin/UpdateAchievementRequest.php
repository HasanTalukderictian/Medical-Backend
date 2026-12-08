<?php

namespace App\Http\Requests\Admin;

use App\Models\Achievement;
use Illuminate\Validation\Rule;

/**
 * PUT /api/admin/achievements/{achievement}
 * Shudhu je field pathabe sheta bodlabe. suffix faka pathale "+" muche jay.
 */
class UpdateAchievementRequest extends StoreAchievementRequest
{
    public function rules(): array
    {
        $item = $this->route('achievement');
        $id = $item instanceof Achievement ? $item->id : null;

        return [
            'label' => ['sometimes', 'required', 'string', 'max:60', $this->uniqueLabel($id)],
            'icon' => ['sometimes', 'required', Rule::in(Achievement::ICONS)],
            'value' => ['sometimes', 'required', 'integer', 'min:0', 'max:'.Achievement::MAX_VALUE],
            'suffix' => ['sometimes', 'nullable', 'string', 'max:5'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
