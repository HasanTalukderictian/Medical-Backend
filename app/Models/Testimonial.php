<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Testimonial extends Model
{
    /** Chobi kon disk e thake (config/filesystems.php) */
    public const DISK = 'public';

    /** Folder (storage/app/public/testimonials) */
    public const DIR = 'testimonials';

    /** Mot kototi review rakha jabe */
    public const MAX_TESTIMONIALS = 20;

    /** Review er lekha koto boro hote pare */
    public const MAX_TEXT = 600;

    /** Chobir limit (frontend o eta pay /api/admin/testimonials er "limits" e) */
    public const MAX_IMAGE_KB = 1024;
    public const MIN_IMAGE_SIZE = 100; // px (prostho ar uchchota duitai)

    protected $fillable = [
        'name', 'slug', 'location', 'tag', 'rating', 'text', 'image_path',
        'sort_order', 'is_active', 'created_by', 'updated_by',
    ];

    protected $casts = [
        'rating' => 'integer',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    protected static function booted(): void
    {
        // Notun review e slug nije banay (naam theke, unique)
        static::creating(function (self $item) {
            if (! $item->slug) {
                $item->slug = static::uniqueSlug($item->name);
            }
        });

        static::saved(fn () => Cache::forget(TestimonialSetting::CACHE_KEY));

        // Review delete hole chobi file o muche dey
        static::deleted(function (self $item) {
            Cache::forget(TestimonialSetting::CACHE_KEY);
            $item->deleteImageFile();
        });
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Website e dekhanor puro URL.
     * asset() je host theke request ashche shetai use kore, tai APP_URL bhul thakleo chobi bhange na.
     */
    public function getImageUrlAttribute(): ?string
    {
        return $this->image_path ? asset('storage/'.ltrim($this->image_path, '/')) : null;
    }

    public function deleteImageFile(?string $path = null): void
    {
        $path = $path ?? $this->image_path;
        if ($path && Storage::disk(self::DISK)->exists($path)) {
            Storage::disk(self::DISK)->delete($path);
        }
    }

    public static function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'review';
        $slug = $base;
        $i = 2;

        while (static::query()
            ->where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))
            ->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
