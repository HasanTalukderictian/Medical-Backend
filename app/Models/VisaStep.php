<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/** Medical Visa > "Our Process" step */
class VisaStep extends Model
{
    public const MAX_ITEMS = 8;

    public const FIELDS = ['title', 'text'];

    protected $fillable = ['title', 'text', 'is_active', 'sort_order'];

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
