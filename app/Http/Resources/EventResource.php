<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Ekta event. start / end "2026-12-20T10:00:00" (timezone chara),
 * jate website / admin je shomoy likhche thik shei shomoy dekhay.
 */
class EventResource extends JsonResource
{
    /** Website e shudhu dorkari field (admin field lukano) */
    public bool $public = false;

    public function forWebsite(): self
    {
        $this->public = true;

        return $this;
    }

    public function toArray(Request $request): array
    {
        $out = [
            'id' => $this->id,
            'title' => $this->title,
            'type' => $this->type,
            'mode' => $this->mode,
            'start' => $this->start_at ? $this->start_at->format('Y-m-d\TH:i:s') : null,
            'end' => $this->end_at ? $this->end_at->format('Y-m-d\TH:i:s') : null,
            'location' => $this->location,
            'city' => $this->city,
            'description' => $this->description,
            'image' => $this->imageUrl(),
            'host' => $this->host,
            'fee' => $this->fee,
            'seats' => $this->seats,
            'booked' => $this->booked,
            'attended' => $this->attended,
            'link' => $this->link,
            'agenda' => array_values(array_map('strval', (array) $this->agenda)),
        ];

        if (! $this->public) {
            $out['status'] = $this->status();
            $out['is_active'] = (bool) $this->is_active;
            $out['created_at'] = $this->created_at ? $this->created_at->toIso8601String() : null;
            $out['updated_at'] = $this->updated_at ? $this->updated_at->toIso8601String() : null;
        }

        return $out;
    }
}
