<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** Stay / Feature / FAQ - model er DATA_FIELDS onujayi */
class AccommodationItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $out = ['id' => $this->id];
        foreach ($this->resource::DATA_FIELDS as $key) {
            $value = $this->{$key};
            $out[$key] = $key === 'features' ? (is_array($value) ? array_values($value) : []) : $value;
        }
        $out['sort_order'] = $this->sort_order;
        $out['is_active'] = (bool) $this->is_active;

        return $out;
    }
}
