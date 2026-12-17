<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

/** Medical Visa page er lekha (ekta-i row) */
class MedicalVisaSetting extends Model
{
    /** Website er public data er cache key (Medical Visa er shob model eta muche) */
    public const CACHE_KEY = 'medical_visa.public';

    public const IMAGE_DIR = 'medical-visa';
    public const IMAGE_MAX_KB = 2048;

    /** lekha field => max lekha */
    public const TEXT = [
        'hero_badge' => 60,
        'hero_title' => 80,
        'hero_highlight' => 40,
        'hero_text' => 400,
        'float_title' => 40,
        'float_text' => 60,
        'services_label' => 40,
        'services_title' => 100,
        'services_text' => 200,
        'steps_label' => 40,
        'steps_title' => 100,
        'docs_label' => 40,
        'docs_title' => 100,
        'docs_text' => 200,
        'personal_title' => 60,
        'medical_title' => 60,
        'countries_label' => 40,
        'countries_title' => 100,
        'countries_text' => 200,
        'note_text' => 500,
        'cta_title' => 100,
        'cta_text' => 200,
    ];

    /** list field => [max line, max lekha] */
    public const LISTS = [
        'hero_points' => [5, 80],
        'personal_docs' => [10, 120],
        'medical_docs' => [10, 120],
    ];

    protected $table = 'visa_settings';

    protected $guarded = ['id'];

    protected $casts = [
        'hero_points' => 'array',
        'personal_docs' => 'array',
        'medical_docs' => 'array',
    ];

    protected static function booted(): void
    {
        static::saved(function () {
            Cache::forget(self::CACHE_KEY);
        });
        static::deleted(function (self $item) {
            if ($item->hero_image) {
                Storage::disk('public')->delete($item->hero_image);
            }
            Cache::forget(self::CACHE_KEY);
        });
    }

    /** Picture er puro link (na thakle null = website er nijer picture) */
    public function imageUrl(): ?string
    {
        return $this->hero_image ? asset('storage/'.$this->hero_image) : null;
    }

    /** Shuru-r lekha (website er ekhonkar lekha) */
    public static function defaults(): array
    {
        return [
            'hero_badge' => 'Medical Visa Assistance',
            'hero_title' => 'Your medical visa,',
            'hero_highlight' => 'made simple',
            'hero_text' => 'From the document checklist to the hospital invitation letter, we guide you through every step of the medical visa process so you can focus on your health.',
            'float_title' => 'Guided Step by Step',
            'float_text' => 'From documents to arrival',
            'hero_points' => ['Complete document guidance', 'Hospital invitation letter support', 'Companion visa assistance'],
            'services_label' => 'How We Help',
            'services_title' => 'Complete support for your visa journey',
            'services_text' => 'Our team handles the paperwork guidance so you do not have to worry.',
            'steps_label' => 'Our Process',
            'steps_title' => '5 simple steps to your visa',
            'docs_label' => 'Documents',
            'docs_title' => 'What you usually need',
            'docs_text' => 'This is a general guide. We send you the exact list for your destination country.',
            'personal_title' => 'Personal Documents',
            'medical_title' => 'Medical Documents',
            'personal_docs' => [
                'Valid passport (6+ months validity)',
                'Passport-size photographs',
                'Completed visa application form',
                'Proof of funds or bank statement',
                'Travel and accommodation details',
            ],
            'medical_docs' => [
                'Medical reports and test results',
                "Doctor's referral or prescription",
                'Hospital appointment confirmation',
                'Hospital invitation letter',
                "Companion's passport and details",
            ],
            'countries_label' => 'Destinations',
            'countries_title' => 'Countries we support',
            'countries_text' => 'Click a country to see the medical visa documents you need.',
            'note_text' => 'Visa rules and requirements differ by country and can change at any time. The final decision is always made by the embassy or immigration authority. We guide you to prepare a complete application.',
            'cta_title' => 'Need help with your medical visa?',
            'cta_text' => 'Talk to our team today and get a clear checklist for your treatment destination.',
        ];
    }

    /** Ekta-i row: na thakle default diye banay */
    public static function current(): self
    {
        return static::query()->first() ?? static::create(static::defaults());
    }
}
