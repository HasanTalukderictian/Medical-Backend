<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class SisterSetting extends Model
{
    /** Website er public data er cache key (Sister er shob model eta muche) */
    public const CACHE_KEY = 'sister.public';

    public const DISK = 'public';
    public const DIR = 'sister-concerns';

    /** Button link: "/contact", "#sc-companies", "https://...", "mailto:...", "tel:..." */
    public const LINK_REGEX = '/^(\/(?!\/)[^\s]*|#[A-Za-z0-9_-]+|https?:\/\/[^\s]+|mailto:[^\s]+|tel:[0-9+\-\s()]+)$/i';

    /** Journey step ar value card er icon (website er SisterConcern.jsx e ache) */
    public const ICONS = ['heart', 'doc', 'plane', 'leaf', 'shield', 'users', 'award', 'link', 'phone', 'clock', 'globe', 'star'];

    public const FIELDS = [
        'hero_badge', 'hero_title', 'hero_highlight', 'hero_title_end', 'hero_text',
        'hero_btn1_label', 'hero_btn1_link', 'hero_btn2_label', 'hero_btn2_link',
        'companies_label', 'companies_title', 'companies_text',
        'journey_label', 'journey_title', 'journey_text',
        'values_label', 'values_title', 'values_text',
    ];

    protected $fillable = [
        'hero_badge', 'hero_title', 'hero_highlight', 'hero_title_end', 'hero_text',
        'hero_btn1_label', 'hero_btn1_link', 'hero_btn2_label', 'hero_btn2_link',
        'companies_label', 'companies_title', 'companies_text',
        'journey_label', 'journey_title', 'journey_text',
        'values_label', 'values_title', 'values_text',
        'updated_by',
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

    /** Default lekha (website er SisterConcern.jsx er motoi) */
    public static function defaults(): array
    {
        return [
            'hero_badge' => 'Our Sister Concerns',
            'hero_title' => 'One family,',
            'hero_highlight' => 'many ways',
            'hero_title_end' => 'to serve you.',
            'hero_text' => 'Akashbari Medical is part of a growing family of companies in healthcare, travel, education, and hospitality. Together, we take care of your journey from start to finish.',
            'hero_btn1_label' => 'Meet Our Companies',
            'hero_btn1_link' => '#sc-companies',
            'hero_btn2_label' => 'Contact Us',
            'hero_btn2_link' => '/contact',
            'companies_label' => 'Our Companies',
            'companies_title' => 'Meet the Akashbari family',
            'companies_text' => 'Each company is an expert in its own field, and all share the same promise: honest, caring service.',
            'journey_label' => 'Better Together',
            'journey_title' => 'How our companies work together for you',
            'journey_text' => 'One call to us, and the whole family takes care of your trip, from treatment to relaxation.',
            'values_label' => 'Our Values',
            'values_title' => 'Different services, the same heart',
            'values_text' => 'Whether you are a patient, a traveller, a student, or a guest at our resort, you will feel the same care and trust that the Akashbari name stands for.',
        ];
    }

    /** Ekta-i row: na thakle default diye banay */
    public static function current(): self
    {
        return static::query()->first() ?? static::create(static::defaults());
    }

    public static function urlFor(?string $path): ?string
    {
        return $path ? asset('storage/'.ltrim($path, '/')) : null;
    }

    public static function deleteFile(?string $path): void
    {
        if ($path && Storage::disk(self::DISK)->exists($path)) {
            Storage::disk(self::DISK)->delete($path);
        }
    }
}
