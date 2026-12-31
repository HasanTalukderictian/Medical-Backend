<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class HomePackage extends Model
{
    /** Chobi kon disk e thake (config/filesystems.php) */
    public const DISK = 'public';

    /** Folder (storage/app/public/home-packages) */
    public const DIR = 'home-packages';

    /** Mot kototi card rakha jabe */
    public const MAX_PACKAGES = 12;

    /** Ek card e kototi treatment lekha jabe */
    public const MAX_ITEMS = 10;

    /** Chobir limit (frontend o eta pay /api/admin/home-packages er "limits" e) */
    public const MAX_IMAGE_KB = 2048;
    public const MIN_IMAGE_WIDTH = 400;
    public const MIN_IMAGE_HEIGHT = 250;

    /** Website er Packages.jsx e je icon gula ache, shudhu egulai neya hoy */
    public const ICONS = [
        'heart', 'ribbon', 'bone', 'brain', 'eye', 'female',
        'tooth', 'kidney', 'lungs', 'baby', 'stomach', 'stetho',
    ];

    protected $fillable = [
        'title', 'slug', 'icon', 'image_path', 'items', 'link', 'is_popular',
        'sort_order', 'is_active', 'created_by', 'updated_by','estimated_cost',
    ];

    protected $casts = [
        'items' => 'array',
        'is_popular' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    protected static function booted(): void
    {
        // Notun card e slug nije banay (title theke, unique)
        static::creating(function (self $package) {
            if (! $package->slug) {
                $package->slug = static::uniqueSlug($package->title);
            }
        });

        static::saved(fn () => Cache::forget(HomePackageSetting::CACHE_KEY));

        // Card delete hole chobi file o muche dey
        static::deleted(function (self $package) {
            Cache::forget(HomePackageSetting::CACHE_KEY);
            $package->deleteImageFile();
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

    public static function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'package';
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
