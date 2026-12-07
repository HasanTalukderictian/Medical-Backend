<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class BannerSlide extends Model
{
    /** Chobi kon disk e thake (config/filesystems.php) */
    public const DISK = 'public';

    /** Folder (storage/app/public/banners) */
    public const DIR = 'banners';

    /** Kototi slide rakha jabe */
    public const MAX_SLIDES = 10;

    protected $fillable = ['image_path', 'alt_text', 'sort_order', 'is_active', 'created_by'];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget(BannerSetting::CACHE_KEY));

        // Slide delete hole chobi file o muche dey
        static::deleted(function (self $slide) {
            Cache::forget(BannerSetting::CACHE_KEY);
            $slide->deleteImageFile();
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

    /** Website e dekhanor puro URL */
    public function getImageUrlAttribute(): ?string
    {
        return $this->image_path ? Storage::disk(self::DISK)->url($this->image_path) : null;
    }

    public function deleteImageFile(?string $path = null): void
    {
        $path = $path ?? $this->image_path;
        if ($path && Storage::disk(self::DISK)->exists($path)) {
            Storage::disk(self::DISK)->delete($path);
        }
    }
}
