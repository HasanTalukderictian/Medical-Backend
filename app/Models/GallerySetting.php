<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class GallerySetting extends Model
{
    /** Website er public data er cache key (Gallery er shob model eta muche) */
    public const CACHE_KEY = 'gallery.public';

    public const DISK = 'public';
    public const DIR = 'gallery';

    /** Button link: "/contact", "#...", "https://...", "mailto:...", "tel:..." */
    public const LINK_REGEX = '/^(\/(?!\/)[^\s]*|#[A-Za-z0-9_-]+|https?:\/\/[^\s]+|mailto:[^\s]+|tel:[0-9+\-\s()]+)$/i';

    public const FIELDS = [
        'hero_badge', 'hero_title', 'hero_highlight', 'hero_text',
        'cta_title', 'cta_text', 'cta_btn_label', 'cta_btn_link',
    ];

    protected $fillable = [
        'hero_badge', 'hero_title', 'hero_highlight', 'hero_text',
        'cta_title', 'cta_text', 'cta_btn_label', 'cta_btn_link',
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

    /** Default lekha (website er Gallery.jsx er motoi) */
    public static function defaults(): array
    {
        return [
            'hero_badge' => 'Gallery',
            'hero_title' => 'Moments of',
            'hero_highlight' => 'care & trust',
            'hero_text' => 'A look at our work, our partner hospitals, and the patient journeys we are proud to support.',
            'cta_title' => 'Ready to start your treatment journey?',
            'cta_text' => 'Talk to our team and get clear guidance on hospitals, cost, and next steps.',
            'cta_btn_label' => 'Contact Us',
            'cta_btn_link' => '/contact',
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
