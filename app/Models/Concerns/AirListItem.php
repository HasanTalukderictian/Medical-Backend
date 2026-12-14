<?php

namespace App\Models\Concerns;

use App\Models\AirAmbulanceSetting;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Air Ambulance er list (service, benefit, step) er common kaj:
 * save/delete hole website cache muche, order, active, reorder.
 * (Laravel 10 e make:trait nai, tai file ta hate banao)
 */
trait AirListItem
{
    protected static function bootAirListItem(): void
    {
        static::saved(function () {
            Cache::forget(AirAmbulanceSetting::CACHE_KEY);
        });
        static::deleted(function () {
            Cache::forget(AirAmbulanceSetting::CACHE_KEY);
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

    public static function nextSortOrder(): int
    {
        return (int) static::max('sort_order') + 1;
    }

    /** Shob id thaklei true, tarpor order save kore */
    public static function reorderTo(array $ids): bool
    {
        $ids = array_map('intval', $ids);
        $all = static::pluck('id')->map(function ($id) {
            return (int) $id;
        })->all();

        $check = $ids;
        sort($check);
        sort($all);
        if ($check !== $all) {
            return false;
        }

        DB::transaction(function () use ($ids) {
            foreach ($ids as $i => $id) {
                static::whereKey($id)->update(['sort_order' => $i + 1]);
            }
        });
        Cache::forget(AirAmbulanceSetting::CACHE_KEY);

        return true;
    }
}
