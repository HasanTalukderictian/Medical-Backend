<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class TeamValue extends Model
{
    public const MAX_VALUES = 6;

    /** Website er Team.jsx e je icon gula ache */
    public const ICONS = ['heart', 'shield', 'clock', 'globe', 'users', 'briefcase', 'building', 'check'];

    protected $fillable = ['icon', 'title', 'text', 'sort_order', 'is_active', 'created_by', 'updated_by'];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget(TeamSetting::CACHE_KEY));
        static::deleted(fn () => Cache::forget(TeamSetting::CACHE_KEY));
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }
}
