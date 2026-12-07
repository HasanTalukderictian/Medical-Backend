<?php

namespace App\Http\Requests\Admin;

use App\Models\Offer;
use App\Rules\SiteLink;
use Illuminate\Validation\Rule;

/**
 * PUT /api/admin/offers/{offer}  (form-data hole POST + _method=PUT)
 * Shudhu je field pathabe sheta bodlabe.
 * Notun image dile purono file muche jay. remove_image=1 dile chobi muche jay.
 */
class UpdateOfferRequest extends StoreOfferRequest
{
    public function rules(): array
    {
        $offer = $this->route('offer');
        $id = $offer instanceof Offer ? $offer->id : null;

        return [
            'title' => ['sometimes', 'required', 'string', 'max:80', $this->uniqueTitle($id)],
            'icon' => ['sometimes', 'required', Rule::in(Offer::ICONS)],
            'link' => ['sometimes', 'required', 'string', 'max:255', new SiteLink()],
            'text' => ['sometimes', 'required', 'string', 'min:20', 'max:600'],
            'image' => ['sometimes', ...self::imageRules()],
            'remove_image' => ['sometimes', 'boolean'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
