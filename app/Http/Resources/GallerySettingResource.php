<?php

namespace App\Http\Resources;

use App\Models\GallerySetting;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GallerySettingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $out = [];
        foreach (GallerySetting::FIELDS as $key) {
            $out[$key] = $this->{$key};
        }
        $out['updated_at'] = $this->updated_at ? $this->updated_at->toIso8601String() : null;

        return $out;
    }
}
