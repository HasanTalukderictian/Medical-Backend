<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class BannerSetting extends Model
{
    /** Website er public banner data er cache key */
    public const CACHE_KEY = 'banner.public';

    protected $fillable = [
        'tag_text', 'title', 'typed_words', 'description', 'trust_points',
        'buttons', 'stats', 'slide_interval', 'address', 'map_link', 'email',
        'phones', 'updated_by',
    ];

    protected $casts = [
        'typed_words' => 'array',
        'trust_points' => 'array',
        'buttons' => 'array',
        'stats' => 'array',
        'phones' => 'array',
        'slide_interval' => 'integer',
    ];

    /** Data bodlale website er cache muche dey */
    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget(self::CACHE_KEY));
        static::deleted(fn () => Cache::forget(self::CACHE_KEY));
    }

    /** Default lekha (website er Banner.jsx er motoi). Seeder ar prothom bar eta use hoy. */
    public static function defaults(): array
    {
        return [
            'tag_text' => 'Akashbari Medical Tourism',
            'title' => 'Saving lives by',
            'typed_words' => ['EMPOWERING PEOPLE', 'CONNECTING HOSPITALS', 'CARING ACROSS BORDERS'],
            'description' => 'We create a shared space for patients, doctors, and hospitals, providing quality, accessible, and affordable medical care across the globe.',
            'trust_points' => ['Free medical opinion', 'Visa & travel support', 'Bangla-speaking team'],
            'buttons' => [
                ['label' => 'Explore Packages', 'url' => '/packages', 'style' => 'green'],
                ['label' => 'Plan Your Treatment', 'url' => '/plan-your-treatment', 'style' => 'green'],
                ['label' => 'Contact Us', 'url' => '/contact', 'style' => 'glass'],
            ],
            'stats' => [
                ['value' => '40+', 'label' => 'Partner hospitals'],
                ['value' => '6', 'label' => 'Countries'],
                ['value' => '24/7', 'label' => 'Patient support'],
            ],
            'slide_interval' => 5000,
            'address' => 'House 43, Road 7, Block G, Banani Dhaka 1213',
            'map_link' => 'https://maps.google.com/?q=House+43,+Road+7,+Block+G,+Banani,+Dhaka+1213',
            'email' => 'medicalservice.akbh@gmail.com',
            'phones' => ['+8801335-075563', '+8801335-146058'],
        ];
    }

    /** Ekta-i row: na thakle default diye banay */
    public static function current(): self
    {
        return static::query()->first() ?? static::create(static::defaults());
    }
}
