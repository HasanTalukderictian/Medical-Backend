<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class AppointmentSetting extends Model
{
    /** Website er public data er cache key */
    public const CACHE_KEY = 'doctor_appointment.public';

    public const MAX_SPECIALTIES = 30;
    public const MAX_COUNTRIES = 20;
    public const MAX_HOW_STEPS = 6;
    public const MAX_BRING_POINTS = 10;
    public const MIN_BOOKING_DAYS = 3;
    public const MAX_BOOKING_DAYS = 60;

    /** Button link: "/contact", "#...", "https://...", "mailto:...", "tel:..." */
    public const LINK_REGEX = '/^(\/(?!\/)[^\s]*|#[A-Za-z0-9_-]+|https?:\/\/[^\s]+|mailto:[^\s]+|tel:[0-9+\-\s()]+)$/i';

    /** Shadharon lekha (string) field */
    public const FIELDS = [
        'hero_badge',
        'hero_title',
        'hero_highlight',
        'hero_text',
        'inperson_title',
        'inperson_text',
        'online_title',
        'online_text',
        'date_note',
        'help_title',
        'help_text',
        'help_btn_label',
        'help_btn_link',
        'how_label',
        'how_title',
        'bring_label',
        'bring_title',
        'bring_text',
    ];

    /** JSON list field */
    public const LIST_FIELDS = ['specialties', 'countries', 'how_steps', 'bring_points'];

    protected $fillable = [
        'hero_badge',
        'hero_title',
        'hero_highlight',
        'hero_text',
        'inperson_title',
        'inperson_text',
        'online_enabled',
        'online_title',
        'online_text',
        'specialties',
        'countries',
        'booking_days',
        'date_note',
        'help_title',
        'help_text',
        'help_btn_label',
        'help_btn_link',
        'how_label',
        'how_title',
        'how_steps',
        'bring_label',
        'bring_title',
        'bring_text',
        'bring_points',
        'updated_by',
    ];

    protected $casts = [
        'online_enabled' => 'boolean',
        'booking_days' => 'integer',
        'specialties' => 'array',
        'countries' => 'array',
        'how_steps' => 'array',
        'bring_points' => 'array',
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

    /** Default lekha (website er DoctorAppointment.jsx er motoi) */
    public static function defaults(): array
    {
        return [
            'hero_badge' => 'Doctor Appointment',
            'hero_title' => 'Book your appointment',
            'hero_highlight' => 'in 3 easy steps',
            'hero_text' => 'Choose a specialty, pick a date that suits you, and our team will confirm your doctor and time and guide you before the visit.',
            'inperson_title' => 'In-person Visit',
            'inperson_text' => 'Meet the doctor at a partner hospital',
            'online_enabled' => true,
            'online_title' => 'Online Video Call',
            'online_text' => 'Consult from home, no travel needed',
            'specialties' => [
                'Cardiology',
                'Oncology',
                'Orthopedics',
                'Neurology',
                'Nephrology & Urology',
                'Gastroenterology',
                'Fertility & IVF',
                'Eye Care',
                'Dental',
                'Cosmetic Surgery',
                'General Medicine',
                'Not sure',
            ],
            'countries' => ['India', 'Thailand', 'Malaysia', 'China', 'Any, suggest for me'],
            'booking_days' => 14,
            'date_note' => 'Our team will call you to confirm the exact time after we check doctor availability.',
            'help_title' => 'Need help booking?',
            'help_text' => 'Our team is happy to book it for you over the phone.',
            'help_btn_label' => 'Contact Us',
            'help_btn_link' => '/contact',
            'how_label' => 'How It Works',
            'how_title' => 'From booking to your visit',
            'how_steps' => [
                ['title' => 'Fill the booking form', 'text' => 'Choose your specialty, preferred date, and share a few details.'],
                ['title' => 'We confirm with you', 'text' => 'Our team calls you to confirm the doctor, time, and any documents.'],
                ['title' => 'Meet your doctor', 'text' => 'Attend your appointment with our coordinator supporting you.'],
            ],
            'bring_label' => 'Be Prepared',
            'bring_title' => 'What to bring to your appointment',
            'bring_text' => 'Having your records ready helps the doctor understand your condition quickly and give you better advice.',
            'bring_points' => [
                'Previous medical reports and test results',
                'Imaging such as X-ray, CT, or MRI',
                'Current medicines or prescriptions',
                'Passport or ID (for hospital visits abroad)',
            ],
        ];
    }

    /** Ekta-i row: na thakle default diye banay */
    public static function current(): self
    {
        return static::query()->first() ?? static::create(static::defaults());
    }
}
