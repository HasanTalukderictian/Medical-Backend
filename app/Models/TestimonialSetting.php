<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class TestimonialSetting extends Model
{
    /** Website er public data er cache key */
    public const CACHE_KEY = 'testimonials.public';

    /** Auto slide er somoy (second) */
    public const MIN_SECONDS = 3;
    public const MAX_SECONDS = 20;

    protected $fillable = [
        'label', 'heading', 'highlight', 'heading_end', 'subtitle',
        'button_label', 'button_link', 'auto_seconds', 'updated_by',
    ];

    protected $casts = [
        'auto_seconds' => 'integer',
    ];

    /** Data bodlale website er cache muche dey */
    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget(self::CACHE_KEY));
        static::deleted(fn () => Cache::forget(self::CACHE_KEY));
    }

    /** Default lekha (website er Testominal.jsx er motoi) */
    public static function defaults(): array
    {
        return [
            'label' => 'Testimonials',
            'heading' => 'What our',
            'highlight' => 'patients say',
            'heading_end' => 'about us',
            'subtitle' => "Making patient's life easier with our services. Real stories from families we helped.",
            'button_label' => 'Share Your Experience',
            'button_link' => '/contact',
            'auto_seconds' => 6,
        ];
    }

    /** Ekta-i row: na thakle default diye banay */
    public static function current(): self
    {
        return static::query()->first() ?? static::create(static::defaults());
    }
}
