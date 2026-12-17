<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/** Medical Visa > "Countries we support" (click korle document list) */
class VisaCountry extends Model
{
    public const MAX_ITEMS = 12;

    /** Ekta country te document: max line, max lekha */
    public const DOCS_MAX = 15;
    public const DOC_LENGTH = 200;

    /** Admin / website e je field gula jay */
    public const FIELDS = ['name', 'hospitals', 'docs'];

    protected $fillable = ['name', 'hospitals', 'docs', 'is_active', 'sort_order'];

    protected $casts = [
        'docs' => 'array',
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
