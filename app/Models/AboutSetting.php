<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class AboutSetting extends Model
{
    /** Website er public data er cache key (About er shob model eta muche) */
    public const CACHE_KEY = 'about.public';

    public const DISK = 'public';
    public const DIR = 'about';

    /** Chobir limit (frontend o pay "limits" e) */
    public const MAX_IMAGE_KB = 3072;
    public const MIN_IMAGE_SIZE = 400; // px

    /** Ei 2 ta chobi upload kora jay: form field => column */
    public const IMAGES = [
        'hero_image' => 'hero_image_path',
        'story_image' => 'story_image_path',
    ];

    /** Button link: "/contact", "https://...", "mailto:...", "tel:..." ("//" diye shuru hole na) */
    public const LINK_REGEX = '/^(\/(?!\/)[^\s]*|https?:\/\/[^\s]+|mailto:[^\s]+|tel:[0-9+\-\s()]+)$/i';

    public const FIELDS = [
        'hero_badge', 'hero_title', 'hero_highlight', 'hero_title_end', 'hero_text',
        'hero_btn1_label', 'hero_btn1_link', 'hero_btn2_label', 'hero_btn2_link',
        'float_title', 'float_text',
        'story_label', 'story_title', 'story_text',
        'why_label', 'why_title', 'why_text',
        'cta_title', 'cta_text', 'cta_btn1_label', 'cta_btn1_link', 'cta_btn2_label', 'cta_btn2_link',
    ];

    protected $fillable = [
        'hero_badge', 'hero_title', 'hero_highlight', 'hero_title_end', 'hero_text',
        'hero_btn1_label', 'hero_btn1_link', 'hero_btn2_label', 'hero_btn2_link',
        'float_title', 'float_text',
        'story_label', 'story_title', 'story_text',
        'why_label', 'why_title', 'why_text',
        'cta_title', 'cta_text', 'cta_btn1_label', 'cta_btn1_link', 'cta_btn2_label', 'cta_btn2_link',
        'hero_image_path', 'story_image_path', 'updated_by',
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

    /** Default lekha (website er About.jsx er motoi) */
    public static function defaults(): array
    {
        return [
            'hero_badge' => 'About Us',
            'hero_title' => 'Your trusted partner in every step of the',
            'hero_highlight' => 'medical journey',
            'hero_title_end' => null,
            'hero_text' => 'Akashbari Medical bridges the gap between patients in Bangladesh and world-class medical facilities across the globe, with transparent, affordable, and fully guided care.',
            'hero_btn1_label' => 'Contact Us',
            'hero_btn1_link' => '/contact',
            'hero_btn2_label' => 'Our Services',
            'hero_btn2_link' => '/services',
            'float_title' => 'Trusted Care',
            'float_text' => 'Guided at every step',
            'story_label' => 'Our Story',
            'story_title' => 'Care without borders, built on trust',
            'story_text' => "We started with a simple belief: where you live should never decide the quality of care you receive. Many families struggle to find the right hospital, understand the cost, and manage travel for treatment abroad.\n\nAkashbari Medical exists to make that journey simple. We connect patients, doctors, and hospitals, and guide every patient with empathy and excellence, from the first consultation to the final follow-up.",
            'why_label' => 'Why Choose Us',
            'why_title' => 'What makes us different',
            'why_text' => 'We combine medical expertise with personal care, so patients and their families feel supported from the very first call.',
            'cta_title' => 'Ready to take the next step in your treatment?',
            'cta_text' => 'Talk to our team today and get clear guidance, a cost estimate, and the right specialist.',
            'cta_btn1_label' => 'Book Appointment',
            'cta_btn1_link' => '/services/doctor-appointment',
            'cta_btn2_label' => 'Contact Us',
            'cta_btn2_link' => '/contact',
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

    /** Story lekha -> paragraph list (faka line diye bhaga) */
    public function storyParagraphs(): array
    {
        $parts = preg_split('/\R\s*\R/', (string) $this->story_text) ?: [];

        $out = [];
        foreach ($parts as $p) {
            $p = trim($p);
            if ($p !== '') {
                $out[] = $p;
            }
        }

        return $out;
    }
}
