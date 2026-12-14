<?php

namespace App\Http\Resources;

use App\Models\TeleSetting;
use App\Models\TeleStep;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** Highlight / Step / Notice - model er DATA_FIELDS onujayi (step e image_url o) */
class TeleItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $out = ['id' => $this->id];
        foreach ($this->resource::DATA_FIELDS as $key) {
            $out[$key] = $this->{$key};
        }
        if ($this->resource instanceof TeleStep) {
            $out['image_url'] = TeleSetting::urlFor($this->image);
        }
        $out['sort_order'] = $this->sort_order;
        $out['is_active'] = (bool) $this->is_active;

        return $out;
    }
}
