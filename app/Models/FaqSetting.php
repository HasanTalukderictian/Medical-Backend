<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class FaqSetting extends Model
{
    /** Website er public data er cache key (FAQ er shob model eta muche) */
    public const CACHE_KEY = 'faq.public';

    /** Button link: "/contact", "#...", "https://...", "mailto:...", "tel:..." */
    public const LINK_REGEX = '/^(\/(?!\/)[^\s]*|#[A-Za-z0-9_-]+|https?:\/\/[^\s]+|mailto:[^\s]+|tel:[0-9+\-\s()]+)$/i';

    public const FIELDS = [
        'hero_badge', 'hero_title', 'hero_highlight', 'hero_text',
        'cta_title', 'cta_text', 'cta_btn_label', 'cta_btn_link', 'cta_btn2_label', 'cta_btn2_link',
    ];

    protected $fillable = [
        'hero_badge', 'hero_title', 'hero_highlight', 'hero_text',
        'cta_title', 'cta_text', 'cta_btn_label', 'cta_btn_link', 'cta_btn2_label', 'cta_btn2_link',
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

    /** Default lekha (website er Faq.jsx er motoi) */
    public static function defaults(): array
    {
        return [
            'hero_badge' => 'FAQ',
            'hero_title' => 'Frequently asked',
            'hero_highlight' => 'questions',
            'hero_text' => 'Quick answers about treatment abroad, hospitals, visa, cost, and support. Cannot find what you need? Our team is happy to help.',
            'cta_title' => 'Still have questions?',
            'cta_text' => 'Our patient support team is ready to listen and guide you. Share your question and we will get back to you shortly.',
            'cta_btn_label' => 'Contact Us',
            'cta_btn_link' => '/contact',
            'cta_btn2_label' => 'Book Appointment',
            'cta_btn2_link' => '/services/doctor-appointment',
        ];
    }

    /** Ekta-i row: na thakle default diye banay */
    public static function current(): self
    {
        return static::query()->first() ?? static::create(static::defaults());
    }
}
