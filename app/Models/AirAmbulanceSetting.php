<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class AirAmbulanceSetting extends Model
{
    /** Website er public data er cache key (Air Ambulance er shob model eta muche) */
    public const CACHE_KEY = 'air_ambulance.public';

    public const DISK = 'public';
    public const DIR = 'air-ambulance';

    /** Chobi: field => [min width, min height] */
    public const IMAGES = [
        'hero_image' => [800, 600],
    ];
    public const IMAGE_MAX_KB = 4096;

    public const MAX_HERO_POINTS = 5;
    public const MAX_CITIES = 30;

    /** Phone: +8801..., 01..., space ba - thakte pare */
    public const PHONE_REGEX = '/^\+?[0-9][0-9\s-]{6,24}$/';

    /** Button link: "/contact", "#...", "https://...", "mailto:...", "tel:..." */
    public const LINK_REGEX = '/^(\/(?!\/)[^\s]*|#[A-Za-z0-9_-]+|https?:\/\/[^\s]+|mailto:[^\s]+|tel:[0-9+\-\s()]+)$/i';

    /** Service ar "Why choose us" box er icon (website er Icon er sathe mile) */
    public const ICONS = ['plane', 'pin', 'bed', 'pulse', 'clock', 'doc', 'wallet', 'users', 'phone', 'check'];

    /** Shadharon lekha (string) field */
    public const FIELDS = [
        'hotline',
        'hero_badge', 'hero_title', 'hero_highlight', 'hero_text',
        'hero_btn_label', 'hero_call_label', 'hero_card_title', 'hero_card_text',
        'alert_title', 'alert_text',
        'services_label', 'services_title', 'services_text',
        'benefits_label', 'benefits_title',
        'request_label', 'request_title', 'request_text', 'form_title',
        'cta_title', 'cta_text', 'cta_call_label', 'cta_btn2_label', 'cta_btn2_link',
    ];

    /** JSON list field */
    public const LIST_FIELDS = ['hero_points', 'cities'];

    protected $fillable = [
        'hotline',
        'hero_badge', 'hero_title', 'hero_highlight', 'hero_text', 'hero_points',
        'hero_btn_label', 'hero_call_label', 'hero_card_title', 'hero_card_text', 'hero_image',
        'alert_title', 'alert_text',
        'services_label', 'services_title', 'services_text',
        'benefits_label', 'benefits_title',
        'request_label', 'request_title', 'request_text', 'form_title', 'cities',
        'cta_title', 'cta_text', 'cta_call_label', 'cta_btn2_label', 'cta_btn2_link',
        'updated_by',
    ];

    protected $casts = [
        'hero_points' => 'array',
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

    /** Default lekha (website er AirAmbulance.jsx er motoi). Hotline admin theke boshabe. */
    public static function defaults(): array
    {
        return [
            'hotline' => null,
            'hero_badge' => 'Air Ambulance',
            'hero_title' => 'Safe medical flights,',
            'hero_highlight' => 'when every minute counts',
            'hero_text' => 'We arrange fast, fully equipped air transfers with a trained medical team, so patients can reach the right hospital safely and quickly.',
            'hero_points' => ['Available 24 hours, 7 days a week', 'Doctor and nurse on every flight', 'Hospital-to-hospital transfer'],
            'hero_btn_label' => 'Request Air Ambulance',
            'hero_call_label' => 'Call Now',
            'hero_card_title' => '24/7 Emergency',
            'hero_card_text' => 'Always ready to fly',
            'alert_title' => 'In an emergency, call us first',
            'alert_text' => 'Our team answers around the clock and will start your plan right away.',
            'services_label' => 'Our Services',
            'services_title' => 'Choose the right way to travel',
            'services_text' => 'Tap an option to start your request. Our doctors will advise the safest choice for the patient.',
            'benefits_label' => 'Why Choose Us',
            'benefits_title' => 'Care in the air, from start to finish',
            'request_label' => 'Request a Flight',
            'request_title' => 'Tell us about the patient',
            'request_text' => 'Share a few details and our medical team will call you with a flight plan and a clear quote.',
            'form_title' => 'Air ambulance request',
            'cities' => ['Dhaka', 'Chittagong', 'Sylhet', 'Delhi', 'Chennai', 'Kolkata', 'Mumbai', 'Bangkok', 'Kuala Lumpur', 'Singapore'],
            'cta_title' => 'Need a medical flight right now?',
            'cta_text' => 'Call us any time. We will take care of the flight so you can focus on the patient.',
            'cta_call_label' => 'Call Now',
            'cta_btn2_label' => 'Contact Us',
            'cta_btn2_link' => '/contact',
        ];
    }

    /** Ekta-i row: na thakle default diye banay */
    public static function current(): self
    {
        return static::query()->first() ?? static::create(static::defaults());
    }

    /** "+880 1XXX-XXXXXX" -> "tel:+8801XXXXXXXXX" */
    public static function telLink(?string $phone): ?string
    {
        $digits = preg_replace('/[^0-9+]/', '', (string) $phone);

        return $digits !== '' ? 'tel:'.$digits : null;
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
