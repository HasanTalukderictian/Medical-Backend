<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/** Air Ticket > "How It Works" step */
class AirTicketStep extends Model
{
    public const MAX_ITEMS = 8;

    /** Admin / website e je field gula jay */
    public const FIELDS = ['title', 'text'];

    protected $table = 'air_ticket_steps';

    protected $fillable = ['title', 'text', 'is_active', 'sort_order'];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    protected static function booted(): void
    {
        static::saved(function () {
            Cache::forget(AirTicketSetting::CACHE_KEY);
        });
        static::deleted(function () {
            Cache::forget(AirTicketSetting::CACHE_KEY);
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
