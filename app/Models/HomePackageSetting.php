<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class HomePackageSetting extends Model
{
    /** Website er public data er cache key */
    public const CACHE_KEY = 'home_packages.public';

    protected $fillable = [
        'label', 'heading', 'highlight', 'subtitle', 'note',
        'button_label', 'button_link', 'quote_link', 'updated_by',
    ];

    /** Data bodlale website er cache muche dey */
    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget(self::CACHE_KEY));
        static::deleted(fn () => Cache::forget(self::CACHE_KEY));
    }

    /** Default lekha (website er Packages.jsx er motoi) */
    public static function defaults(): array
    {
        return [
            'label' => 'Medical Packages',
            'heading' => 'Our',
            'highlight' => 'Treatment Packages',
            'subtitle' => 'Compare our treatment packages and pricing, structured to match your medical needs and budget.',
            'note' => 'Costs are estimates. The final price depends on your medical reports and the hospital you choose.',
            'button_label' => 'View All Packages',
            'button_link' => '/packages',
            'quote_link' => '/services/medical-consultation',
        ];
    }

    /** Ekta-i row: na thakle default diye banay */
    public static function current(): self
    {
        return static::query()->first() ?? static::create(static::defaults());
    }
}
