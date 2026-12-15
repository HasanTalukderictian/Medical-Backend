<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class ContactSetting extends Model
{
    /** Website er public data er cache key (Contact er shob model eta muche) */
    public const CACHE_KEY = 'contact.public';

    /** Phone: +8801..., 01..., space ba - thakte pare */
    public const PHONE_REGEX = '/^\+?[0-9][0-9\s-]{6,24}$/';

    /** list field => [max line, max lekha] */
    public const LISTS = [
        'hours' => [4, 60],
        'services' => [15, 60],
    ];

    /** Shadharon lekha (string) field */
    public const FIELDS = [
        'phone', 'whatsapp', 'email', 'address',
        'hero_badge', 'hero_title', 'hero_highlight', 'hero_text',
        'info_title', 'info_text', 'wa_label',
        'form_title', 'form_text', 'success_title', 'success_text',
    ];

    protected $guarded = ['id'];

    protected $casts = [
        'hours' => 'array',
        'services' => 'array',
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

    /** Shuru-r lekha (website er Contact.jsx er motoi). Phone, WhatsApp, email, address admin theke boshabe. */
    public static function defaults(): array
    {
        return [
            'phone' => null,
            'whatsapp' => null,
            'email' => null,
            'address' => null,
            'hours' => ['Sat - Thu: 9:00 AM - 8:00 PM'],
            'hero_badge' => 'Contact Us',
            'hero_title' => "We're here to help you",
            'hero_highlight' => 'get the right care',
            'hero_text' => 'Have a question about treatment, hospitals, visa, or travel? Send us a message and our team will guide you.',
            'info_title' => 'Get in touch',
            'info_text' => 'Reach us directly or fill in the form. We will get back to you shortly.',
            'wa_label' => 'Chat on WhatsApp',
            'form_title' => 'Send us a message',
            'form_text' => 'Fields marked with * are required.',
            'services' => [
                'Health Card', 'Medical Consultation', 'Tele Consultation', 'Doctor Appointment',
                'Medical Visa Assistance', 'Air Ticket', 'Medical Accommodation', 'Patient Support Service',
                'Air Ambulance Service', 'Transport', 'Training & Development', 'Other',
            ],
            'success_title' => 'Message sent!',
            'success_text' => 'Thank you for contacting us. Our team will reach out to you very soon.',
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

    /** "+880 1XXX-XXXXXX" -> "https://wa.me/8801XXXXXXXXX" */
    public static function waLink(?string $phone): ?string
    {
        $digits = preg_replace('/[^0-9]/', '', (string) $phone);

        return $digits !== '' ? 'https://wa.me/'.$digits : null;
    }
}
