<?php

namespace Database\Seeders;

use App\Models\Offer;
use App\Models\OfferSetting;
use Illuminate\Database\Seeder;

/**
 * php artisan db:seed --class=OfferSeeder
 * Heading ar 12 ta service card banay (website er Offer.jsx er motoi).
 * Age thekei thakle kichu bodlay na. Chobi admin panel theke upload korte hobe.
 */
class OfferSeeder extends Seeder
{
    public function run(): void
    {
        if (! OfferSetting::query()->exists()) {
            OfferSetting::create(OfferSetting::defaults());
        }

        if (Offer::query()->exists()) {
            return;
        }

        $offers = [
            ['medical-consultation', 'Medical Consultation', 'stetho', '/services/medical-consultation',
                'Connect with leading international specialists for expert second opinions, diagnostic reviews, and comprehensive treatment planning tailored to your condition.'],
            ['medical-tourism', 'Medical Tourism', 'globe', '/hospitals',
                'Along with international treatment assistance, we also provide support for visa assistance, Air Ticket Reservation, pick-up and drop-off, and other travel-related services for patients & their attendants.'],
            ['air-ambulance-service', 'Air Ambulance Service', 'plane', '/services/air-ambulance-service',
                'Emergency air ambulance flight coordination equipped with advanced ICU setups and qualified medical crew for critical patient transfers across borders.'],
            ['hospitalizations-ipd', 'Hospitalizations (IPD)', 'home', '/services/medical-accommodation',
                'Comfortable, sanitised and budget-friendly living options located close to partner hospitals for patients and their attendants during treatment.'],
            ['patient-support-service', 'Patient Support Service', 'heart', '/services/patient-support-service',
                'We provide dedicated patient support with guidance, coordination, and compassionate care to ensure a smooth and stress-free treatment journey.'],
            ['interpreter-service', 'Interpreter Service', 'language', '/services/interpreter',
                'We provide language interpretation services for patients in any country, as well as tour guide services. This helps patients communicate clearly with doctors and hospital staff.'],
            ['tele-consultation', 'Tele Consultation', 'video', '/services/tele-consultation',
                'Convenient video consultations with specialist doctors abroad from the comfort of your home, allowing you to access expert advice without travelling.'],
            ['transport', 'Transport', 'car', '/services/transport',
                'We provide safe, reliable, and comfortable transportation services to ensure patients reach their medical appointments and hospitals on time.'],
            ['local-guide', 'Local Guide', 'map', '/services/local-guide',
                'A friendly local guide helps you find your way around the city, from hospitals and pharmacies to markets, money exchange and places to eat.'],
            ['pick-and-drop', 'Pick & Drop', 'car', '/services/pick-and-drop',
                'Our team meets you at the airport and takes you to your hotel or hospital, and brings you back when your treatment is done.'],
            ['hotel', 'Hotel', 'bed', '/services/hotel',
                'Clean, safe and affordable hotels near your hospital, booked for you and your attendants before you arrive.'],
            ['doctor-appointment', 'Doctor Appointment', 'calendar', '/services/doctor-appointment',
                'We book your appointment with the right specialist at the right hospital, so you see the doctor without long waits.'],
        ];

        foreach ($offers as $i => [$slug, $title, $icon, $link, $text]) {
            Offer::create([
                'slug' => $slug,
                'title' => $title,
                'icon' => $icon,
                'link' => $link,
                'text' => $text,
                'sort_order' => $i + 1,
                'is_active' => true,
            ]);
        }
    }
}
