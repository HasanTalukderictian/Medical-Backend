<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BannerSettingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'tag_text' => $this->tag_text,
            'title' => $this->title,
            'typed_words' => $this->typed_words ?? [],
            'description' => $this->description,
            'trust_points' => $this->trust_points ?? [],
            'buttons' => $this->buttons ?? [],
            'stats' => $this->stats ?? [],
            'slide_interval' => $this->slide_interval,
            'contact' => [
                'address' => $this->address,
                'map_link' => $this->map_link,
                'email' => $this->email,
                'phones' => $this->phones ?? [],
            ],
            'updated_at' => optional($this->updated_at)->toIso8601String(),
        ];
    }
}
