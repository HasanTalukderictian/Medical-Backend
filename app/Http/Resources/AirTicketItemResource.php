<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** Route / step - model er FIELDS onujayi */
class AirTicketItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $out = ['id' => $this->id];
        foreach ($this->resource::FIELDS as $key) {
            $out[$key] = $this->{$key};
        }
        $out['is_active'] = (bool) $this->is_active;
        $out['sort_order'] = (int) $this->sort_order;

        return $out;
    }
}
