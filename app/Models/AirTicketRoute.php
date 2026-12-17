<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/** Air Ticket > "Popular Routes" card (Dhaka to ...) */
class AirTicketRoute extends Model
{
    public const MAX_ITEMS = 12;

    /** Admin / website e je field gula jay */
    public const FIELDS = ['city', 'country'];

    protected $table = 'air_ticket_routes';

    protected $fillable = ['city', 'country', 'is_active', 'sort_order'];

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
