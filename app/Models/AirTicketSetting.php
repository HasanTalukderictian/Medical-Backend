<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

/** Air Ticket page er lekha (ekta-i row) */
class AirTicketSetting extends Model
{
    /** Website er public data er cache key (Air Ticket er shob model eta muche) */
    public const CACHE_KEY = 'air_ticket.public';

    public const IMAGE_DIR = 'air-ticket';
    public const IMAGE_MAX_KB = 2048;

    /** lekha field => max lekha */
    public const TEXT = [
        'hero_badge' => 60,
        'hero_title' => 80,
        'hero_highlight' => 40,
        'hero_text' => 400,
        'float_title' => 40,
        'float_text' => 60,
        'form_title' => 60,
        'routes_label' => 40,
        'routes_title' => 100,
        'routes_text' => 200,
        'steps_label' => 40,
        'steps_title' => 100,
        'cta_title' => 100,
        'cta_text' => 200,
    ];

    /** list field => [max line, max lekha] */
    public const LISTS = [
        'hero_points' => [5, 80],
    ];

    /** From / To dropdown: max desh, ek deshe max city, city/desh er naam er max lekha */
    public const CITY_COUNTRIES = 12;
    public const CITIES_PER_COUNTRY = 15;
    public const CITY_LENGTH = 60;

    /** Form e "Travelers" dropdown e max koto jon */
    public const TRAVELERS_LIMIT = 20;

    protected $table = 'air_ticket_settings';

    protected $guarded = ['id'];

    protected $casts = [
        'hero_points' => 'array',
        'city_groups' => 'array',
        'max_travelers' => 'integer',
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

    /** Dropdown er shob city (ek line e) */
    public function allCities(): array
    {
        $out = [];
        foreach ((array) $this->city_groups as $group) {
            foreach ((array) ($group['cities'] ?? []) as $city) {
                $out[] = (string) $city;
            }
        }

        return array_values(array_unique($out));
    }

    /** Shuru-r lekha (website er ekhonkar lekha) */
    public static function defaults(): array
    {
        return [
            'hero_badge' => 'Air Ticket',
            'hero_title' => 'Travel for treatment,',
            'hero_highlight' => 'stress-free',
            'hero_text' => 'We book comfortable and suitable flights for patients and their companions, with support for special assistance, so you can focus on your health.',
            'float_title' => 'Fly with Support',
            'float_text' => 'Assistance at every step',
            'hero_points' => ['Best available fare options', 'Support for patients & companions', 'Wheelchair & special assistance'],
            'form_title' => 'Request your flight',
            'city_groups' => [
                ['country' => 'Bangladesh', 'cities' => ['Dhaka', 'Chattogram', 'Sylhet']],
                ['country' => 'India', 'cities' => ['Delhi', 'Mumbai', 'Chennai', 'Kolkata']],
                ['country' => 'Thailand', 'cities' => ['Bangkok']],
                ['country' => 'Malaysia', 'cities' => ['Kuala Lumpur']],
                ['country' => 'Singapore', 'cities' => ['Singapore']],
                ['country' => 'China', 'cities' => ['Beijing', 'Shanghai']],
            ],
            'default_from' => 'Dhaka',
            'max_travelers' => 6,
            'routes_label' => 'Popular Routes',
            'routes_title' => 'Flights to our partner hospital cities',
            'routes_text' => 'Tap a destination to start your request. We will send you the best options.',
            'steps_label' => 'How It Works',
            'steps_title' => 'Book your flight in 4 steps',
            'cta_title' => 'Ready to plan your journey?',
            'cta_text' => 'Tell us where and when you want to travel, and we will take care of the rest.',
        ];
    }

    /** Ekta-i row: na thakle default diye banay */
    public static function current(): self
    {
        return static::query()->first() ?? static::create(static::defaults());
    }
}
