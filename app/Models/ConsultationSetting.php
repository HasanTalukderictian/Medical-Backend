<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class ConsultationSetting extends Model
{
    /** Website er public data er cache key (Consultation er shob model eta muche) */
    public const CACHE_KEY = 'consultation.public';

    public const DISK = 'public';
    public const DIR = 'consultation';

    /** Chobi: field => [min width, min height] */
    public const IMAGES = [
        'why_image' => [800, 600],
        'why_inset_image' => [300, 300],
    ];
    public const IMAGE_MAX_KB = 4096;

    public const MAX_TRUST_POINTS = 5;
    public const MAX_SPECIALTIES = 30;
    public const MAX_STEPS = 8;
    public const MAX_WHY_POINTS = 8;

    /** Button link: "/contact", "#...", "https://...", "mailto:...", "tel:..." */
    public const LINK_REGEX = '/^(\/(?!\/)[^\s]*|#[A-Za-z0-9_-]+|https?:\/\/[^\s]+|mailto:[^\s]+|tel:[0-9+\-\s()]+)$/i';

    /** Website er icon gula (highlight ar offer card e) */
    public const ICONS = ['doctor', 'hospital', 'wallet', 'support', 'file', 'calendar', 'language', 'heart'];

    /** Shadharon lekha (string) field */
    public const FIELDS = [
        'hero_badge', 'hero_title', 'hero_highlight', 'hero_text',
        'hero_btn_label', 'hero_btn_link', 'hero_btn2_label', 'hero_btn2_link',
        'form_title', 'form_text',
        'offers_label', 'offers_title', 'offers_text',
        'steps_label', 'steps_title',
        'why_label', 'why_title', 'why_text', 'why_card_title', 'why_card_text',
        'faq_label', 'faq_title',
        'cta_title', 'cta_text', 'cta_btn_label', 'cta_btn_link', 'cta_btn2_label', 'cta_btn2_link',
    ];

    /** JSON list field */
    public const LIST_FIELDS = ['trust_points', 'specialties', 'steps', 'why_points'];

    protected $fillable = [
        'hero_badge', 'hero_title', 'hero_highlight', 'hero_text', 'trust_points',
        'hero_btn_label', 'hero_btn_link', 'hero_btn2_label', 'hero_btn2_link',
        'form_title', 'form_text', 'specialties',
        'offers_label', 'offers_title', 'offers_text',
        'steps_label', 'steps_title', 'steps',
        'why_label', 'why_title', 'why_text', 'why_points', 'why_image', 'why_inset_image', 'why_card_title', 'why_card_text',
        'faq_label', 'faq_title',
        'cta_title', 'cta_text', 'cta_btn_label', 'cta_btn_link', 'cta_btn2_label', 'cta_btn2_link',
        'updated_by',
    ];

    protected $casts = [
        'trust_points' => 'array',
        'specialties' => 'array',
        'steps' => 'array',
        'why_points' => 'array',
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

    /** Default lekha (website er MedicalConsultation.jsx er motoi) */
    public static function defaults(): array
    {
        return [
            'hero_badge' => 'Medical Consultation',
            'hero_title' => 'Consult the right specialist,',
            'hero_highlight' => 'with expert guidance',
            'hero_text' => 'We help you understand your condition, choose the best doctor and hospital, and book your consultation, so you can decide about treatment with confidence.',
            'trust_points' => ['Experienced specialists', 'Partner hospitals in 5 countries', 'Transparent cost estimate'],
            'hero_btn_label' => 'Book Appointment',
            'hero_btn_link' => '/services/doctor-appointment',
            'hero_btn2_label' => 'Try Online Consultation',
            'hero_btn2_link' => '/services/tele-consultation',
            'form_title' => 'Request a free consultation',
            'form_text' => 'Share a few details and we will call you back.',
            'specialties' => [
                'Cardiology', 'Oncology', 'Orthopedics', 'Neurology', 'Nephrology & Urology', 'Gastroenterology',
                'Fertility & IVF', 'Eye Care', 'Dental', 'Cosmetic Surgery', 'Other / Not sure',
            ],
            'offers_label' => 'What We Offer',
            'offers_title' => 'Everything you need before and after your consultation',
            'offers_text' => 'From understanding your reports to follow-up care, our team supports you at every step.',
            'steps_label' => 'How It Works',
            'steps_title' => 'Your consultation in 5 simple steps',
            'steps' => [
                ['title' => 'Share Your Case', 'text' => 'Tell us about your condition and send your medical reports.'],
                ['title' => 'Expert Review', 'text' => 'Our team reviews your records and suggests suitable options.'],
                ['title' => 'Choose Doctor & Hospital', 'text' => 'Compare options and pick the one that fits you best.'],
                ['title' => 'Book Consultation', 'text' => 'We confirm your appointment, visa, travel, and stay.'],
                ['title' => 'Consult & Follow-up', 'text' => 'Meet your doctor with our support, then continue care after treatment.'],
            ],
            'why_label' => 'Why Choose Us',
            'why_title' => 'A simple, caring path to the right treatment',
            'why_text' => 'Finding the right doctor can feel confusing and stressful. We take that burden off you with clear advice, honest costs, and a team that stays with you.',
            'why_points' => [
                'Guidance in your own language',
                'No hidden charges, clear estimates',
                'Visa, travel, and stay arranged for you',
                'Your information stays private and safe',
            ],
            'why_card_title' => 'One team',
            'why_card_text' => 'from first call to follow-up',
            'faq_label' => 'FAQ',
            'faq_title' => 'Common questions',
            'cta_title' => 'Ready to talk to a specialist?',
            'cta_text' => 'Book your consultation today and take the first step toward the right treatment.',
            'cta_btn_label' => 'Book Appointment',
            'cta_btn_link' => '/services/doctor-appointment',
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
}
