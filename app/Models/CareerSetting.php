<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class CareerSetting extends Model
{
    /** Website er public data er cache key (Career er shob model eta muche) */
    public const CACHE_KEY = 'career.public';

    /** Common benefit: max line, max lekha */
    public const BENEFITS_MAX = 10;
    public const BENEFIT_LENGTH = 150;

    /** Shadharon lekha field */
    public const FIELDS = ['hero_eyebrow', 'hero_title', 'hero_text', 'cta_title', 'cta_text', 'hr_email'];

    protected $guarded = ['id'];

    protected $casts = [
        'benefits' => 'array',
    ];

    protected static function booted(): void
    {
        static::saved(function () {
            Cache::forget(self::CACHE_KEY);
        });
        static::deleted(function () {
            Cache::forget(self::CACHE_KEY);
        });
    }

    /** Shuru-r lekha (website er Career.jsx er motoi). HR email admin theke boshabe. */
    public static function defaults(): array
    {
        return [
            'hero_eyebrow' => 'Careers at Akashbari Medical',
            'hero_title' => 'Join Our Team',
            'hero_text' => 'Be part of a caring team that helps patients get the right treatment, at home and abroad.',
            'cta_title' => "Don't see the right role?",
            'cta_text' => 'We are always looking for caring people. Send us your CV and we will keep it for future openings.',
            'hr_email' => null,
            'benefits' => [
                'Medical support for you and your family',
                'Two festival bonuses a year and yearly increment',
                'Training, mentoring and clear path to promotion',
                'Chance to visit partner hospitals in India, Thailand and Malaysia',
                'Friendly and caring team',
            ],
        ];
    }

    /** Ekta-i row: na thakle default diye banay */
    public static function current(): self
    {
        return static::query()->first() ?? static::create(static::defaults());
    }
}
