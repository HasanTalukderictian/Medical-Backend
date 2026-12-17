<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** Country / service / step - model er FIELDS onujayi */
class MedicalVisaItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $out = ['id' => $this->id];
        foreach ($this->resource::FIELDS as $key) {
            $out[$key] = $this->{$key};
        }
        if (array_key_exists('docs', $out)) {
            $docs = [];
            foreach ((array) $out['docs'] as $d) {
                $docs[] = ['text' => (string) ($d['text'] ?? ''), 'opt' => (bool) ($d['opt'] ?? false)];
            }
            $out['docs'] = $docs;
        }
        $out['is_active'] = (bool) $this->is_active;
        $out['sort_order'] = (int) $this->sort_order;

        return $out;
    }
}
