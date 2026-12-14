<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class MedicineSetting extends Model
{
    /** Website er public data er cache key (Medicine er shob model eta muche) */
    public const CACHE_KEY = 'medicine.public';

    /** Phone: +8801..., 01..., space ba - thakte pare */
    public const PHONE_REGEX = '/^\+?[0-9][0-9\s-]{6,24}$/';

    /** Card er icon (website er Icon er sathe mile) */
    public const ICONS = [
        'shield', 'rx', 'snow', 'stamp', 'upload', 'store', 'home', 'ribbon', 'kidney', 'syringe',
        'dna', 'heart', 'brain', 'baby', 'liver', 'pill', 'plane', 'thermo', 'clock', 'file',
    ];

    /** list field => [max item, max lekha] */
    public const LISTS = [
        'hero_points' => [6, 40],
        'track_steps' => [6, 50],
        'request_points' => [5, 50],
        'notice_points' => [6, 200],
    ];

    /** Shadharon lekha (string) field */
    public const FIELDS = [
        'hotline', 'whatsapp',
        'hero_badge', 'hero_title', 'hero_highlight', 'hero_text', 'hero_btn_label', 'hero_wa_label',
        'track_code', 'track_temp', 'track_from', 'track_from_text', 'track_to', 'track_to_text',
        'pillars_label', 'pillars_title', 'pillars_text',
        'steps_label', 'steps_title', 'steps_text',
        'cats_label', 'cats_title', 'cats_text', 'cats_note',
        'request_label', 'request_title', 'request_text', 'call_label', 'form_note',
        'notice_title',
    ];

    protected $guarded = ['id'];

    protected $casts = [
        'hero_points' => 'array',
        'track_steps' => 'array',
        'request_points' => 'array',
        'notice_points' => 'array',
        'track_show' => 'boolean',
        'track_done' => 'integer',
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

    /** Default lekha (website er Medicine.jsx er motoi). Phone/WhatsApp admin theke boshabe. */
    public static function defaults(): array
    {
        return [
            'hotline' => null,
            'whatsapp' => null,
            'hero_badge' => 'Overseas Pharmacy Support',
            'hero_title' => 'Authentic prescribed medicines,',
            'hero_highlight' => 'delivered to Bangladesh',
            'hero_text' => 'Access life-saving, specialised and international prescription medicines from verified and licensed pharmacies in Thailand, with complete prescription verification, cold-chain handling and regulatory clearance.',
            'hero_points' => ['100% authentic', 'Prescription verified', 'Cold-chain safe', 'Customs cleared'],
            'hero_btn_label' => 'Upload Prescription',
            'hero_wa_label' => 'Ask a Pharmacist',
            'track_show' => true,
            'track_code' => 'MED-204518',
            'track_temp' => '4.2°C',
            'track_from' => 'Bangkok',
            'track_from_text' => 'Licensed pharmacy',
            'track_to' => 'Dhaka',
            'track_to_text' => 'Your doorstep',
            'track_steps' => ['Prescription verified', 'Sourced from licensed pharmacy', 'Cold-chain packed (2–8°C)', 'Customs clearance', 'Out for delivery'],
            'track_done' => 3,
            'pillars_label' => 'Why trust us',
            'pillars_title' => 'Safe, genuine and fully cleared',
            'pillars_text' => 'Four promises behind every medicine we deliver from Thailand to Bangladesh.',
            'steps_label' => 'How it works',
            'steps_title' => 'From prescription to your doorstep',
            'steps_text' => 'A simple, transparent process. You approve the price before we buy anything.',
            'cats_label' => 'What we can source',
            'cats_title' => 'Specialised medicines, on valid prescription',
            'cats_text' => 'We focus on medicines that are hard to find or not available in Bangladesh.',
            'cats_note' => "Can't find your medicine here? Upload your prescription and our pharmacist will check availability for you.",
            'request_label' => 'Request a medicine',
            'request_title' => 'Upload your prescription, get a quote',
            'request_text' => 'Our pharmacist will verify your prescription and send you the price, availability and delivery time, usually within 24 hours.',
            'request_points' => ['Valid prescription required', 'Quote within 24 hours', 'No payment until you approve'],
            'call_label' => 'Talk to a pharmacist',
            'form_note' => 'No payment now. We confirm price and delivery time first.',
            'notice_title' => 'Important to know',
            'notice_points' => [
                'We supply prescription medicines only against a valid prescription from a registered doctor.',
                'We do not supply narcotics, controlled substances, or medicines that cannot be legally imported into Bangladesh.',
                "We do not give medical advice. Please follow your doctor's instructions on how to use any medicine.",
            ],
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
