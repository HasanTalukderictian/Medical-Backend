<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class AccommodationSetting extends Model
{
    /** Website er public data er cache key (Accommodation er shob model eta muche) */
    public const CACHE_KEY = 'accommodation.public';

    public const DISK = 'public';
    public const DIR = 'accommodation';

    public const IMAGE_MAX_KB = 4096;
    public const IMAGE_MIN_WIDTH = 800;
    public const IMAGE_MIN_HEIGHT = 600;

    public const MAX_POINTS = 5;
    public const MAX_STEPS = 5;
    public const MAX_CITIES = 30;

    /** Button link: "/contact", "#...", "https://...", "mailto:...", "tel:..." */
    public const LINK_REGEX = '/^(\/(?!\/)[^\s]*|#[A-Za-z0-9_-]+|https?:\/\/[^\s]+|mailto:[^\s]+|tel:[0-9+\-\s()]+)$/i';

    /** Website er icon gula (stay ar feature card e) */
    public const ICONS = ['bed', 'home', 'hotel', 'users', 'pin', 'shield', 'wheelchair', 'car', 'wallet', 'support', 'check'];

    /** Shadharon lekha (string) field */
    public const FIELDS = [
        'hero_badge', 'hero_title', 'hero_highlight', 'hero_text',
        'float_title', 'float_text', 'hero_btn_label', 'talk_btn_label', 'talk_btn_link',
        'stays_label', 'stays_title', 'stays_text',
        'features_label', 'features_title',
        'request_label', 'request_title', 'request_text',
        'faq_label', 'faq_title',
        'cta_title', 'cta_text', 'cta_btn_label', 'cta_btn_link', 'cta_btn2_label', 'cta_btn2_link',
    ];

    /** JSON list field */
    public const LIST_FIELDS = ['hero_points', 'steps', 'cities'];

    protected $fillable = [
        'hero_badge', 'hero_title', 'hero_highlight', 'hero_text', 'hero_points', 'hero_image',
        'float_title', 'float_text', 'hero_btn_label', 'talk_btn_label', 'talk_btn_link',
        'stays_label', 'stays_title', 'stays_text',
        'features_label', 'features_title',
        'request_label', 'request_title', 'request_text', 'steps',
        'faq_label', 'faq_title',
        'cta_title', 'cta_text', 'cta_btn_label', 'cta_btn_link', 'cta_btn2_label', 'cta_btn2_link',
        'cities', 'updated_by',
    ];

    protected $casts = [
        'hero_points' => 'array',
        'steps' => 'array',
        'cities' => 'array',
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

    /** Default lekha (website er Accomation.jsx er motoi) */
    public static function defaults(): array
    {
        return [
            'hero_badge' => 'Medical Accommodation',
            'hero_title' => 'A comfortable stay',
            'hero_highlight' => 'as you choose',
            'hero_text' => 'Recovering far from home should feel safe and easy. We arrange clean, comfortable, and affordable places to stay for patients and their families during treatment.',
            'hero_points' => ['Stays close to partner hospitals', 'Comfortable for patients & families', 'Options for every budget'],
            'float_title' => 'Rest & Recover',
            'float_text' => 'Close to your hospital',
            'hero_btn_label' => 'Request a Stay',
            'talk_btn_label' => 'Talk to Us',
            'talk_btn_link' => '/contact',
            'stays_label' => 'Stay Options',
            'stays_title' => 'Choose a stay that fits your needs',
            'stays_text' => 'Tap an option to start your request. We will send you the best places available.',
            'features_label' => 'Why Stay With Us',
            'features_title' => 'Designed for patients and families',
            'request_label' => 'Request Accommodation',
            'request_title' => 'Tell us when and where you need a stay',
            'request_text' => 'Share a few details and our team will send you suitable options with clear pricing.',
            'steps' => [
                ['title' => 'Tell Us Your Needs', 'text' => 'Share your dates, hospital, and who is traveling.'],
                ['title' => 'Get Stay Options', 'text' => 'We send suitable places with clear pricing.'],
                ['title' => 'Confirm Your Booking', 'text' => 'Choose one and we confirm it for you.'],
            ],
            'faq_label' => 'FAQ',
            'faq_title' => 'Common questions',
            'cta_title' => 'Need a place to stay during treatment?',
            'cta_text' => 'Let us handle your stay, so you and your family can focus on recovery.',
            'cta_btn_label' => 'Contact Us',
            'cta_btn_link' => '/contact',
            'cta_btn2_label' => 'Transport Service',
            'cta_btn2_link' => '/services/transport',
            'cities' => ['Delhi', 'Chennai', 'Kolkata', 'Mumbai', 'Bangkok', 'Kuala Lumpur', 'Singapore', 'Beijing', 'Shanghai', 'Dhaka'],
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
