<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;

/**
 * Admin: field er naam admin panel er moto (active, featured, image_url, gallery [{path,url}])
 * Website card: forWebsite()
 * Website details page: forWebsite(true) -> about, highlights, treatments, facilities, gallery, reviews o ashe
 */
class HospitalResource extends JsonResource
{
    public bool $public = false;

    public bool $full = false;

    public function forWebsite(bool $full = false): self
    {
        $this->public = true;
        $this->full = $full;

        return $this;
    }

    private static function strings($v): array
    {
        return array_values(array_filter(array_map('strval', (array) $v), 'strlen'));
    }

    private function treatmentList(): array
    {
        $out = [];
        foreach ((array) $this->treatments as $t) {
            if (is_array($t) && ! empty($t['name'])) {
                $out[] = ['name' => (string) $t['name'], 'stay' => (string) ($t['stay'] ?? '')];
            }
        }

        return $out;
    }

    public function toArray(Request $request): array
    {
        $specialties = self::strings($this->specialties);
        $accreditations = self::strings($this->accreditations);
        $image = $this->imageUrl();

        if ($this->public) {
            $data = [
                'id' => $this->id,
                'slug' => $this->slug,
                'name' => $this->name,
                'country' => $this->countryName(),
                'countrySlug' => $this->country,
                'city' => $this->city,
                'address' => $this->address,
                'beds' => $this->beds,
                'rating' => $this->rating,
                'founded' => $this->founded,
                'short' => Str::limit(trim((string) $this->description), 160),
                'cover' => $image,
                'specialties' => $specialties,
                'accreditations' => $accreditations,
                'featured' => (bool) $this->is_featured,
            ];

            if ($this->full) {
                $data['description'] = $this->description;
                $data['reviews'] = $this->reviews;
                $data['about'] = $this->aboutParagraphs();
                $data['highlights'] = self::strings($this->highlights);
                $data['treatments'] = $this->treatmentList();
                $data['facilities'] = self::strings($this->facilities);
                $data['gallery'] = array_column($this->galleryItems(), 'url');
            }

            return $data;
        }

        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'country' => $this->country,
            'country_name' => $this->countryName(),
            'city' => $this->city,
            'address' => $this->address,
            'beds' => $this->beds,
            'rating' => $this->rating,
            'reviews' => $this->reviews,
            'founded' => $this->founded,
            'description' => $this->description,
            'about' => $this->about,
            'highlights' => self::strings($this->highlights),
            'treatments' => $this->treatmentList(),
            'facilities' => self::strings($this->facilities),
            'specialties' => $specialties,
            'accreditations' => $accreditations,
            'image' => $image,
            'image_url' => $image,
            'gallery' => $this->galleryItems(),
            'featured' => (bool) $this->is_featured,
            'active' => (bool) $this->is_active,
            'created_at' => $this->created_at ? $this->created_at->toIso8601String() : null,
            'updated_at' => $this->updated_at ? $this->updated_at->toIso8601String() : null,
        ];
    }
}
