<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class OfferSetting extends Model
{
    /** Website er public offer data er cache key */
    public const CACHE_KEY = 'offers.public';

    protected $fillable = ['label', 'heading', 'highlight', 'subtitle', 'updated_by'];

    /** Data bodlale website er cache muche dey */
    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget(self::CACHE_KEY));
        static::deleted(fn () => Cache::forget(self::CACHE_KEY));
    }

    /** Default lekha (website er Offer.jsx er motoi) */
    public static function defaults(): array
    {
        return [
            'label' => 'Our Services',
            'heading' => 'What We',
            'highlight' => 'Offer',
            'subtitle' => 'From the first medical opinion to your journey home, we take care of every step of your treatment abroad.',
        ];
    }

    /** Ekta-i row: na thakle default diye banay */
    public static function current(): self
    {
        return static::query()->first() ?? static::create(static::defaults());
    }
}
