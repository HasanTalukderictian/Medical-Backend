<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TeamMember extends Model
{
    public const DISK = 'public';
    public const DIR = 'team';

    public const TYPES = ['leader', 'member'];

    /** Koto jon rakha jabe */
    public const MAX_LEADERS = 6;
    public const MAX_MEMBERS = 60;

    /** Chobir limit (frontend o pay "limits" e) */
    public const MAX_IMAGE_KB = 2048;
    public const MIN_IMAGE_SIZE = 200; // px

    public const MAX_LANGUAGES = 6;

    protected $fillable = [
        'type', 'name', 'slug', 'role', 'department_id', 'city', 'bio', 'quote', 'languages',
        'email', 'linkedin', 'photo_path', 'sort_order', 'is_active', 'created_by', 'updated_by',
    ];

    protected $casts = [
        'languages' => 'array',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
        'department_id' => 'integer',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $item) {
            if (! $item->slug) {
                $item->slug = static::uniqueSlug($item->name);
            }
        });

        static::saved(fn () => Cache::forget(TeamSetting::CACHE_KEY));

        // Delete hole chobi file o muche
        static::deleted(function (self $item) {
            Cache::forget(TeamSetting::CACHE_KEY);
            $item->deletePhotoFile();
        });
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(TeamDepartment::class, 'department_id');
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOfType(Builder $query, string $type): Builder
    {
        return $query->where('type', $type);
    }

    public function getPhotoUrlAttribute(): ?string
    {
        return $this->photo_path ? asset('storage/'.ltrim($this->photo_path, '/')) : null;
    }

    public function deletePhotoFile(?string $path = null): void
    {
        $path = $path ?? $this->photo_path;
        if ($path && Storage::disk(self::DISK)->exists($path)) {
            Storage::disk(self::DISK)->delete($path);
        }
    }

    public static function maxFor(string $type): int
    {
        return $type === 'leader' ? self::MAX_LEADERS : self::MAX_MEMBERS;
    }

    public static function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'member';
        $slug = $base;
        $i = 2;
        while (static::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
