<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/** Medical Visa > "How We Help" card */
class VisaService extends Model
{
    public const MAX_ITEMS = 9;

    /** Website er Icon e je gula ache */
    public const ICONS = ['list', 'mail', 'form', 'calendar', 'users', 'refresh', 'shield', 'doc', 'info', 'check'];

    public const FIELDS = ['icon', 'title', 'text'];

    protected $fillable = ['icon', 'title', 'text', 'is_active', 'sort_order'];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    protected static function booted(): void
    {
        static::saved(function () {
            Cache::forget(MedicalVisaSetting::CACHE_KEY);
        });
        static::deleted(function () {
            Cache::forget(MedicalVisaSetting::CACHE_KEY);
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
}
