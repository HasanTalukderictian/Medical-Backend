<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class TeamDepartment extends Model
{
    public const MAX_DEPARTMENTS = 10;

    protected $fillable = ['name', 'slug', 'sort_order', 'is_active', 'created_by', 'updated_by'];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $item) {
            if (! $item->slug) {
                $item->slug = static::uniqueSlug($item->name);
            }
        });
        static::saved(fn () => Cache::forget(TeamSetting::CACHE_KEY));
        static::deleted(fn () => Cache::forget(TeamSetting::CACHE_KEY));
    }

    public function members(): HasMany
    {
        return $this->hasMany(TeamMember::class, 'department_id');
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public static function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'department';
        $slug = $base;
        $i = 2;
        while (static::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
