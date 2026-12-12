<?php

namespace App\Http\Resources;

use App\Models\SisterConcern;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SisterStatResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        // auto_count: website e dekhano (active) company er shonkha
        $value = $this->auto_count ? SisterConcern::active()->count() : (int) $this->value;

        return [
            'id' => $this->id,
            'value' => $value,
            'suffix' => (string) ($this->suffix ?? ''),
            'label' => $this->label,
            'auto_count' => (bool) $this->auto_count,
            'sort_order' => $this->sort_order,
            'is_active' => (bool) $this->is_active,
        ];
    }
}
