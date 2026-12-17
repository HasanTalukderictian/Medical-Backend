<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/** Partner hospital (list page + details page) */
class Hospital extends Model
{
    /** code => naam (admin er COUNTRIES er sathe mil) */
    public const COUNTRIES = [
        'india' => 'India',
        'thailand' => 'Thailand',
        'malaysia' => 'Malaysia',
        'singapore' => 'Singapore',
        'china' => 'China',
    ];

    public const IMAGE_DIR = 'hospitals';

    public const GALLERY_DIR = 'hospitals/gallery';

    public const IMAGE_MAX_KB = 2048;

    public const GALLERY_MAX = 8;

    public const CACHE_KEY = 'hospitals.public';

    protected $table = 'hospitals';

    protected $fillable = [
        'name', 'slug', 'country', 'city', 'address', 'beds', 'rating', 'reviews', 'founded', 'description',
        'about', 'highlights', 'treatments', 'facilities', 'specialties', 'accreditations',
        'image', 'gallery', 'is_featured', 'is_active', 'updated_by',
    ];

    protected $casts = [
        'beds' => 'integer',
        'rating' => 'float',
        'reviews' => 'integer',
        'founded' => 'integer',
        'highlights' => 'array',
        'treatments' => 'array',
        'facilities' => 'array',
        'specialties' => 'array',
        'accreditations' => 'array',
        'gallery' => 'array',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    protected static function booted(): void
    {
        // Naam theke slug (ek-i naam hole -2, -3 ...)
        static::saving(function (Hospital $h) {
            if (! $h->slug || $h->isDirty('name')) {
                $h->slug = self::uniqueSlug($h->name, $h->id);
            }
        });
        static::saved(function () {
            Cache::forget(self::CACHE_KEY);
        });
        static::deleted(function (Hospital $h) {
            Cache::forget(self::CACHE_KEY);
            $files = (array) $h->gallery;
            if ($h->image) {
                $files[] = $h->image;
            }
            if ($files) {
                Storage::disk('public')->delete($files);
            }
        });
    }

    public static function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'hospital';
        $base = mb_substr($base, 0, 160);
        $slug = $base;
        $i = 2;
        while (self::where('slug', $slug)->when($ignoreId, function ($q) use ($ignoreId) {
            $q->where('id', '!=', $ignoreId);
        })->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /** Featured age, tarpor rating, tarpor naam */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderByDesc('is_featured')->orderByDesc('rating')->orderBy('name');
    }

    public function countryName(): string
    {
        return self::COUNTRIES[$this->country] ?? ucfirst((string) $this->country);
    }

    public function imageUrl(): ?string
    {
        return $this->image ? asset('storage/'.$this->image) : null;
    }

    /** Gallery: [{path, url}] */
    public function galleryItems(): array
    {
        $out = [];
        foreach ((array) $this->gallery as $path) {
            if (is_string($path) && $path !== '') {
                $out[] = ['path' => $path, 'url' => asset('storage/'.$path)];
            }
        }

        return $out;
    }

    /** About text -> paragraph list (faka line diye alada) */
    public function aboutParagraphs(): array
    {
        $text = trim((string) ($this->about ?: $this->description));
        if ($text === '') {
            return [];
        }
        $parts = preg_split('/\n\s*\n/u', str_replace("\r", '', $text));

        return array_values(array_filter(array_map('trim', $parts), 'strlen'));
    }
}
