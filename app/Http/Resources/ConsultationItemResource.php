<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** Highlight / Offer / FAQ - model er DATA_FIELDS onujayi */
class ConsultationItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $out = ['id' => $this->id];
        foreach ($this->resource::DATA_FIELDS as $key) {
            $out[$key] = $this->{$key};
        }
        $out['sort_order'] = $this->sort_order;
        $out['is_active'] = (bool) $this->is_active;

        return $out;
    }
}
