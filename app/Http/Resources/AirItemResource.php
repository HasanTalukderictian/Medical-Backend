<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** Service / Benefit / Step - model er DATA_FIELDS onujayi */
class AirItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $out = ['id' => $this->id];
        foreach ($this->resource::DATA_FIELDS as $key) {
            $v = $this->{$key};
            $out[$key] = $key === 'features' ? (is_array($v) ? array_values($v) : []) : $v;
        }
        $out['sort_order'] = $this->sort_order;
        $out['is_active'] = (bool) $this->is_active;

        return $out;
    }
}
