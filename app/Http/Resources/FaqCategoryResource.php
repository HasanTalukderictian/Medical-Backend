<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FaqCategoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'sort_order' => $this->sort_order,
            'is_active' => (bool) $this->is_active,
            // withCount('faqs') dile ashe (admin e)
            'faqs_count' => isset($this->faqs_count) ? (int) $this->faqs_count : null,
        ];
    }
}
