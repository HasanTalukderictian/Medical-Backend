<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/** Job post */
class CareerJob extends Model
{
    public const MAX_ITEMS = 50;

    public const TYPES = ['Full-time', 'Part-time', 'Remote', 'Contract', 'Internship'];

    /** list field => [max line, max lekha] */
    public const LISTS = [
        'responsibilities' => [12, 200],
        'requirements' => [12, 200],
        'benefits' => [10, 150],
    ];

    protected $fillable = [
        'title', 'department', 'location', 'type', 'experience', 'salary', 'vacancy',
        'start_time', 'end_time', 'deadline', 'summary', 'overview',
        'responsibilities', 'requirements', 'benefits',
        'is_urgent', 'is_active', 'sort_order', 'created_by', 'updated_by',
    ];

    protected $casts = [
        'responsibilities' => 'array',
        'requirements' => 'array',
        'benefits' => 'array',
        'deadline' => 'date',
        'vacancy' => 'integer',
        'is_urgent' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    protected static function booted(): void
    {
        static::saved(function () {
            Cache::forget(CareerSetting::CACHE_KEY);
        });
        static::deleted(function () {
            Cache::forget(CareerSetting::CACHE_KEY);
        });
    }

    public function applications(): HasMany
    {
        return $this->hasMany(CareerApplication::class);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /** Deadline par hoy nai (deadline na thakle shob shomoy open) */
    public function scopeOpen(Builder $query): Builder
    {
        return $query->where(function ($w) {
            $w->whereNull('deadline')->orWhereDate('deadline', '>=', now()->toDateString());
        });
    }

    public function isOpen(): bool
    {
        return $this->is_active && (! $this->deadline || $this->deadline->endOfDay()->isFuture());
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
        Cache::forget(CareerSetting::CACHE_KEY);

        return true;
    }
}
