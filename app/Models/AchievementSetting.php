<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class AchievementSetting extends Model
{
    /** Website er public data er cache key */
    public const CACHE_KEY = 'achievements.public';

    protected $fillable = ['eyebrow', 'heading', 'updated_by'];

    /** Data bodlale website er cache muche dey */
    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget(self::CACHE_KEY));
        static::deleted(fn () => Cache::forget(self::CACHE_KEY));
    }

    /** Default lekha (website er Achievements.jsx er motoi) */
    public static function defaults(): array
    {
        return [
            'eyebrow' => 'Our',
            'heading' => 'Achievements',
        ];
    }

    /** Ekta-i row: na thakle default diye banay */
    public static function current(): self
    {
        return static::query()->first() ?? static::create(static::defaults());
    }
}
