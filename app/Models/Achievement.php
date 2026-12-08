<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class Achievement extends Model
{
    /** Mot kototi card rakha jabe */
    public const MAX_ACHIEVEMENTS = 8;

    /** Number er shorbochcho man */
    public const MAX_VALUE = 9999999;

    /** Website er Achievements.jsx e je icon gula ache, shudhu egulai neya hoy */
    public const ICONS = [
        'globe', 'caduceus', 'hospital', 'doctor', 'people',
        'award', 'heart', 'plane', 'calendar', 'star',
    ];

    protected $fillable = [
        'label', 'slug', 'icon', 'value', 'suffix',
        'sort_order', 'is_active', 'created_by', 'updated_by',
    ];

    protected $casts = [
        'value' => 'integer',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    protected static function booted(): void
    {
        // Notun card e slug nije banay (label theke, unique)
        static::creating(function (self $item) {
            if (! $item->slug) {
                $item->slug = static::uniqueSlug($item->label);
            }
        });

        static::saved(fn () => Cache::forget(AchievementSetting::CACHE_KEY));
        static::deleted(fn () => Cache::forget(AchievementSetting::CACHE_KEY));
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public static function uniqueSlug(string $label, ?int $ignoreId = null): string
    {
        $base = Str::slug($label) ?: 'achievement';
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
