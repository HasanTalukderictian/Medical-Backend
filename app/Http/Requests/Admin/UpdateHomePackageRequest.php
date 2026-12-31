<?php

namespace App\Http\Requests\Admin;

use App\Models\HomePackage;
use App\Rules\SiteLink;
use Illuminate\Validation\Rule;

/**
 * PUT /api/admin/home-packages/{package}  (form-data hole POST + _method=PUT)
 * Shudhu je field pathabe sheta bodlabe.
 * link faka pathale link muche jay (tokhon card quote page e jay).
 * Notun image dile purono file muche jay. remove_image=1 dile chobi muche jay.
 */
class UpdateHomePackageRequest extends StoreHomePackageRequest
{
    public function rules(): array
    {
        $package = $this->route('package');
        $id = $package instanceof HomePackage ? $package->id : null;

        return [
            'title' => ['sometimes', 'required', 'string', 'max:80', $this->uniqueTitle($id)],
            'icon' => ['sometimes', 'required', Rule::in(HomePackage::ICONS)],
            'items' => ['sometimes', 'required', 'array', 'min:1', 'max:'.HomePackage::MAX_ITEMS],
            'items.*' => ['required', 'string', 'max:60'],
            'link' => ['sometimes', 'nullable', 'string', 'max:255', new SiteLink()],
            'is_popular' => ['sometimes', 'boolean'],
            'image' => ['sometimes', ...self::imageRules()],
            'estimated_cost' => ['nullable', 'string', 'max:60'],
            'remove_image' => ['sometimes', 'boolean'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
