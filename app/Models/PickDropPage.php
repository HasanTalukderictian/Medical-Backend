<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

/**
 * Website er Pick & Drop page er lekha. Table e shudhu ekta row thake.
 * Admin kichu save na korle defaults() dekhay.
 */
class PickDropPage extends Model
{
    /** Website e je icon gula ache (PickDrop.jsx er paths) */
    public const ICONS = [
        'landing', 'takeoff', 'swap', 'doc', 'radar', 'sign', 'hospital', 'wheelchair',
        'bag', 'car', 'suv', 'users', 'check', 'phone', 'pin', 'clock', 'shield', 'star',
    ];

    public const LIMITS = [
        'hero_points' => 5,
        'stats' => 4,
        'steps' => 8,
        'services' => 12,
        'cities' => 20,
        'vehicles' => 10,
        'image_kb' => 3072,
    ];

    protected $table = 'pick_drop_pages';

    protected $fillable = ['content', 'hero_image'];

    protected $casts = ['content' => 'array'];

    public static function defaults(): array
    {
        return [
            'hero' => [
                'badge' => 'Patient Airport Transfer',
                'title' => 'Land stress-free.',
                'highlight' => "We'll be waiting",
                'title_end' => 'at the airport.',
                'text' => 'Safe and comfortable airport pick & drop for patients and families travelling abroad for treatment. A friendly driver, a clean car, and a direct ride to your hospital or hotel.',
                'points' => ['Live flight tracking', 'Name board welcome', 'Wheelchair friendly'],
            ],
            'contact' => [
                'phone' => '',
                'whatsapp' => '',
                'helpline_label' => '24/7 helpline',
                'whatsapp_label' => 'Book on WhatsApp',
            ],
            'form' => [
                'title' => 'Book your ride',
                'badge' => 'Free waiting on delays',
                'note' => 'No payment now. We confirm the price before your trip.',
            ],
            'stats' => [
                ['value' => '5,000+', 'label' => 'Airport transfers', 'icon' => 'car'],
                ['value' => '6', 'label' => 'Cities covered', 'icon' => 'pin'],
                ['value' => '24/7', 'label' => 'Support team', 'icon' => 'clock'],
                ['value' => '4.9', 'label' => 'Average rating', 'icon' => 'star'],
            ],
            'steps' => [
                'label' => 'How it works',
                'title' => 'From the plane to your hospital in 4 easy steps',
                'text' => 'We plan every detail so you can focus on your treatment, not on finding a taxi.',
                'items' => [
                    ['icon' => 'doc', 'title' => 'Share flight details', 'text' => 'Send your flight number, arrival time and where you are going.'],
                    ['icon' => 'radar', 'title' => 'We track your flight', 'text' => 'Our team watches your flight live, so delays never leave you waiting.'],
                    ['icon' => 'sign', 'title' => 'Meet & greet', 'text' => 'Your driver waits at arrivals holding a board with your name.'],
                    ['icon' => 'hospital', 'title' => 'Safe drop-off', 'text' => 'We take you straight to your hospital, hotel or guest house.'],
                ],
            ],
            'services' => [
                'label' => 'What we offer',
                'title' => 'Transfers made for patients',
                'text' => "Every ride is planned around the patient's comfort, health and hospital schedule.",
                'items' => [
                    ['icon' => 'landing', 'title' => 'Airport Pickup', 'text' => 'Comfortable ride from the airport to your hospital or hotel on arrival.'],
                    ['icon' => 'takeoff', 'title' => 'Airport Drop', 'text' => 'On-time drop to the airport after discharge, with luggage help.'],
                    ['icon' => 'hospital', 'title' => 'Hospital Visits', 'text' => 'Daily rides between your stay and the hospital for check-ups and tests.'],
                    ['icon' => 'wheelchair', 'title' => 'Wheelchair Support', 'text' => 'Wheelchair at the gate and accessible vehicles for limited mobility.'],
                    ['icon' => 'sign', 'title' => 'Name Board Welcome', 'text' => 'A friendly face waiting at arrivals, so you never feel lost.'],
                    ['icon' => 'bag', 'title' => 'Luggage Help', 'text' => 'Drivers help load and carry your bags and medical documents.'],
                ],
            ],
            'cta' => [
                'title' => 'Flying for treatment soon?',
                'text' => 'Share your flight details and we will take care of the ride. Need a car for the whole stay?',
                'button' => 'Book Pick & Drop',
                'link_text' => 'See local transport',
            ],
            'cities' => [
                ['city' => 'Chennai', 'country' => 'India', 'airport' => 'MAA'],
                ['city' => 'Delhi NCR', 'country' => 'India', 'airport' => 'DEL'],
                ['city' => 'Kolkata', 'country' => 'India', 'airport' => 'CCU'],
                ['city' => 'Mumbai', 'country' => 'India', 'airport' => 'BOM'],
                ['city' => 'Bangkok', 'country' => 'Thailand', 'airport' => 'BKK'],
                ['city' => 'Kuala Lumpur', 'country' => 'Malaysia', 'airport' => 'KUL'],
            ],
            'vehicles' => [
                ['name' => 'Sedan'],
                ['name' => 'SUV / Family Car'],
                ['name' => 'Wheelchair Van'],
                ['name' => 'Micro-Bus'],
            ],
        ];
    }

    /** Table er row (na thakle notun, save hoy na) */
    public static function current(): self
    {
        return static::query()->first() ?? new static();
    }

    /** Saved lekha + default (je key save hoy nai sheta default theke) */
    public function merged(): array
    {
        $out = self::defaults();
        $saved = is_array($this->content) ? $this->content : [];
        foreach ($out as $key => $def) {
            if (! array_key_exists($key, $saved)) {
                continue;
            }
            $val = $saved[$key];
            if (array_is_list($def)) {
                // list (stats, cities, vehicles): save kora list i nibo
                if (is_array($val)) {
                    $out[$key] = array_values($val);
                }
            } elseif (is_array($val)) {
                $out[$key] = array_replace($def, $val);
            }
        }

        return $out;
    }

    public function heroImageUrl(): ?string
    {
        return $this->hero_image ? asset('storage/'.$this->hero_image) : null;
    }

    /** Booking form er city value: "Chennai (MAA)" */
    public static function cityValues(): array
    {
        return array_map(
            fn ($c) => trim(($c['city'] ?? '').' ('.($c['airport'] ?? '').')'),
            self::current()->merged()['cities']
        );
    }

    public static function vehicleValues(): array
    {
        return array_map(fn ($v) => (string) ($v['name'] ?? ''), self::current()->merged()['vehicles']);
    }

    public function deleteHeroImage(): void
    {
        if ($this->hero_image) {
            Storage::disk('public')->delete($this->hero_image);
        }
    }
}
