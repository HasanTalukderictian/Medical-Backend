<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class TeleSetting extends Model
{
    /** Website er public data er cache key (Tele er shob model eta muche) */
    public const CACHE_KEY = 'tele_consultation.public';

    public const DISK = 'public';
    public const DIR = 'tele-consultation';

    /** Chobi: field => [min width, min height] */
    public const IMAGES = [
        'hero_image' => [1200, 600],
        'cta_image' => [500, 400],
    ];
    public const IMAGE_MAX_KB = 4096;

    public const MAX_HERO_POINTS = 5;

    /** Button link: "/contact", "#...", "https://...", "mailto:...", "tel:..." */
    public const LINK_REGEX = '/^(\/(?!\/)[^\s]*|#[A-Za-z0-9_-]+|https?:\/\/[^\s]+|mailto:[^\s]+|tel:[0-9+\-\s()]+)$/i';

    /** Highlight box er icon (website er Icon er sathe mile) */
    public const ICONS = ['doctor', 'file', 'language', 'plane', 'video', 'clock', 'target', 'hospital', 'shield'];

    /** Shadharon lekha (string) field */
    public const FIELDS = [
        'hero_eyebrow', 'hero_title', 'hero_highlight', 'hero_text',
        'hero_btn_label', 'hero_btn_link', 'hero_btn2_label', 'hero_btn2_link',
        'hero_card_title', 'hero_card_text',
        'process_label', 'process_title',
        'notice_title', 'notice_text',
        'cta_label', 'cta_title', 'cta_text',
        'cta_btn_label', 'cta_btn_link', 'cta_btn2_label', 'cta_btn2_link',
        'cta_note', 'cta_card_title', 'cta_card_text',
    ];

    /** JSON list field */
    public const LIST_FIELDS = ['hero_points'];

    protected $fillable = [
        'hero_eyebrow', 'hero_title', 'hero_highlight', 'hero_text', 'hero_points',
        'hero_btn_label', 'hero_btn_link', 'hero_btn2_label', 'hero_btn2_link',
        'hero_card_title', 'hero_card_text', 'hero_image',
        'process_label', 'process_title',
        'notice_title', 'notice_text',
        'cta_label', 'cta_title', 'cta_text',
        'cta_btn_label', 'cta_btn_link', 'cta_btn2_label', 'cta_btn2_link',
        'cta_note', 'cta_card_title', 'cta_card_text', 'cta_image',
        'updated_by',
    ];

    protected $casts = [
        'hero_points' => 'array',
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

    /** Default lekha (website er Telemedicine.jsx er motoi) */
    public static function defaults(): array
    {
        return [
            'hero_eyebrow' => 'Online consultation with top Chinese specialists',
            'hero_title' => 'Not sure about your diagnosis or',
            'hero_highlight' => 'treatment plan?',
            'hero_text' => 'Get a written review, video consultation, or multidisciplinary second opinion from top Chinese specialists. Upload your medical records and receive expert guidance before your next decision.',
            'hero_points' => ['Records reviewed by senior specialists', 'English & Bangla coordination', 'No obligation to travel'],
            'hero_btn_label' => 'Book Online Consultation',
            'hero_btn_link' => '/contact',
            'hero_btn2_label' => 'See How It Works',
            'hero_btn2_link' => '#process',
            'hero_card_title' => 'Video consultation',
            'hero_card_text' => 'With interpreter support',
            'process_label' => 'Process',
            'process_title' => 'How the second opinion process works',
            'notice_title' => 'Important medical notice',
            'notice_text' => "Akashbari Medical's second opinion service is based on the medical records you provide. It is not emergency care and does not replace your local physician. Any treatment decision should be made together with your licensed healthcare provider.",
            'cta_label' => 'Start remotely',
            'cta_title' => 'Get another expert view before your next medical decision',
            'cta_text' => 'Choose a written review, video consultation, or multidisciplinary case review from selected Chinese specialists.',
            'cta_btn_label' => 'Book Online Consultation',
            'cta_btn_link' => '/contact',
            'cta_btn2_label' => 'Talk to a Coordinator',
            'cta_btn2_link' => '/contact',
            'cta_note' => 'Start remotely. No obligation to travel.',
            'cta_card_title' => 'Live with specialist',
            'cta_card_text' => 'Interpreter included',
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
