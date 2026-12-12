<?php

namespace App\Http\Resources;

use App\Models\GallerySetting;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GalleryPhotoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'category_id' => $this->gallery_category_id,
            'category' => $this->relationLoaded('category') && $this->category ? $this->category->name : null,
            'image_url' => GallerySetting::urlFor($this->image_path),
            'width' => $this->width,
            'height' => $this->height,
            'sort_order' => $this->sort_order,
            'is_active' => (bool) $this->is_active,
        ];
    }
}
