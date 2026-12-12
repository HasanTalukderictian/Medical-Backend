<?php

namespace App\Http\Resources;

use App\Models\SisterConcern;
use App\Models\SisterSetting;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SisterConcernResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $domain = $this->domain;
        if (! $domain && $this->url && ! $this->is_internal) {
            $domain = SisterConcern::domainFrom($this->url);
        }

        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'name' => $this->name,
            'short' => $this->short ?: SisterConcern::initials((string) $this->name),
            'url' => $this->url,
            'is_internal' => (bool) $this->is_internal,
            'domain' => $domain,
            'domain_input' => $this->domain, // admin form er jonno (faka thakle auto)
            'category' => $this->category,
            'subtitle' => $this->subtitle,
            'color' => $this->color,
            'logo_url' => SisterSetting::urlFor($this->logo_path),
            'image_url' => SisterSetting::urlFor($this->image_path),
            'tagline' => $this->tagline,
            'text' => $this->text,
            'services' => array_values($this->services ?: []),
            'is_group_head' => (bool) $this->is_group_head,
            'sort_order' => $this->sort_order,
            'is_active' => (bool) $this->is_active,
        ];
    }
}
