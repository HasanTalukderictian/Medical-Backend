<?php

namespace Database\Seeders;

use App\Models\SisterConcern;
use App\Models\SisterJourneyStep;
use App\Models\SisterSetting;
use App\Models\SisterStat;
use App\Models\SisterValue;
use Illuminate\Database\Seeder;

/**
 * php artisan db:seed --class=SisterSeeder
 * Website er SisterConcern.jsx er lekha diye shuru kore. Age thekei data thakle oi ongsho bodlay na.
 * Logo ar chobi admin panel theke upload korte hobe. Na thakle website nijer logo/chobi dekhay
 * (slug milie: holidays, resort, medical, rupkatha, eduworld, global, cholojai).
 */
class SisterSeeder extends Seeder
{
    public function run(): void
    {
        if (! SisterSetting::query()->exists()) {
            SisterSetting::create(SisterSetting::defaults());
        }

        if (! SisterConcern::query()->exists()) {
            $concerns = [
                [
                    'slug' => 'holidays', 'name' => 'Akashbari Holidays', 'short' => 'AH',
                    'url' => 'https://www.akashbariholidays.com/', 'is_internal' => false, 'domain' => 'akashbariholidays.com',
                    'category' => 'Travel & Holidays', 'subtitle' => 'Group Head', 'color' => '#689f38',
                    'tagline' => 'Holiday packages, made simple',
                    'text' => 'Complete holiday solutions for families, couples and groups, with tour packages, hotel booking and travel planning at home and abroad.',
                    'services' => ['Tour packages', 'Hotel booking', 'Air tickets', 'Visa support'],
                    'is_group_head' => true,
                ],
                [
                    'slug' => 'resort', 'name' => 'Akashbari Hotels & Resorts', 'short' => 'AR',
                    'url' => 'https://akashbariresort.com/', 'is_internal' => false, 'domain' => 'akashbariresort.com',
                    'category' => '5-Star Resorts', 'subtitle' => 'Independent Company', 'color' => '#c2603a',
                    'tagline' => 'Relax, refresh, reconnect with nature',
                    'text' => 'A peaceful resort for weekend getaways, family holidays and corporate events, with comfortable rooms, fresh food and natural surroundings.',
                    'services' => ['Rooms & cottages', 'Restaurant', 'Events & picnics', 'Day-long packages'],
                ],
                [
                    'slug' => 'medical', 'name' => 'Akashbari Medical', 'short' => 'AM',
                    'url' => '/', 'is_internal' => true, 'domain' => 'akashbarimedical.com',
                    'category' => 'Medical Tourism', 'subtitle' => 'Sister Concern', 'color' => '#4f7d29',
                    'tagline' => 'World-class treatment abroad, made simple',
                    'text' => 'Complete medical tourism support, from choosing the right hospital and doctor to medical visa, travel, stay and care until recovery.',
                    'services' => ['Treatment planning', 'Hospital & doctor booking', 'Medical visa support', 'Patient support abroad'],
                ],
                [
                    'slug' => 'rupkatha', 'name' => 'Rupkatha Tours BD', 'short' => 'RT',
                    'url' => 'https://rupkathatoursbd.com/', 'is_internal' => false, 'domain' => 'rupkathatoursbd.com',
                    'category' => 'Tours & Travel', 'subtitle' => 'Sister Concern', 'color' => '#f58a3c',
                    'tagline' => 'Explore the beauty of Bangladesh',
                    'text' => 'Guided tours and group trips to the most beautiful places in Bangladesh and beyond, planned with care so you can just enjoy the journey.',
                    'services' => ['Group tours', 'Domestic trips', 'Corporate tours', 'Guided travel'],
                ],
                [
                    'slug' => 'eduworld', 'name' => 'Rupkatha EduWorld', 'short' => 'RE',
                    'url' => null, 'is_internal' => false, 'domain' => null,
                    'category' => 'Student Consultation', 'subtitle' => 'Sister Concern', 'color' => '#2563a8',
                    'tagline' => 'Your pathway to the right university',
                    'text' => 'Friendly, honest student consultation for study abroad, from choosing a country and course to applications, documents and visa preparation.',
                    'services' => ['Study abroad counselling', 'Course & university selection', 'Application support', 'Visa preparation'],
                ],
                [
                    'slug' => 'global', 'name' => 'AGS-Akashbari Global Services', 'short' => 'AG',
                    'url' => 'https://www.akashbariglobalservice.com/', 'is_internal' => false, 'domain' => 'akashbariglobalservice.com',
                    'category' => 'Student Counseling', 'subtitle' => 'Sister Concern', 'color' => '#2f7f8f',
                    'tagline' => 'Your trusted guide to studying abroad',
                    'text' => 'Expert guidance for students who dream of studying abroad, from choosing the right country and university to admission, scholarships and student visa.',
                    'services' => ['University admission', 'Student visa', 'Scholarship guidance', 'IELTS & test prep'],
                ],
                [
                    'slug' => 'cholojai', 'name' => 'Cholojai', 'short' => 'CJ',
                    'url' => 'https://cholojai.co/', 'is_internal' => false, 'domain' => 'cholojai.co',
                    'category' => 'Online Travel', 'subtitle' => 'Sister Concern', 'color' => '#7a5cc7',
                    'tagline' => "Let's go, anywhere, anytime",
                    'text' => 'An easy online platform to plan and book your next trip. Search, compare and book travel in just a few clicks.',
                    'services' => ['Online booking', 'Flights', 'Hotels', 'Travel deals'],
                ],
            ];
            foreach ($concerns as $i => $c) {
                $c['sort_order'] = $i + 1;
                SisterConcern::create($c);
            }
        }

        if (! SisterStat::query()->exists()) {
            $stats = [
                [0, '', 'Companies in the group', true],
                [10, '+', 'Years of service', false],
                [50, 'K+', 'Happy customers', false],
                [100, '+', 'Team members', false],
            ];
            foreach ($stats as $i => [$value, $suffix, $label, $auto]) {
                SisterStat::create([
                    'value' => $value, 'suffix' => $suffix, 'label' => $label,
                    'auto_count' => $auto, 'sort_order' => $i + 1,
                ]);
            }
        }

        if (! SisterJourneyStep::query()->exists()) {
            $steps = [
                ['heart', 'Treatment plan', 'Akashbari Medical', 'We find the right hospital and doctor.'],
                ['doc', 'Visa & documents', 'Akashbari Global Service', 'Visa file and paperwork handled.'],
                ['plane', 'Tickets & travel', 'Akashbari Holidays · Cholojai', 'Best fares and easy booking.'],
                ['leaf', 'Rest & recovery', 'Akashbari Resort · Rupkatha Tours', 'Relax and recover after treatment.'],
            ];
            foreach ($steps as $i => [$icon, $title, $by, $text]) {
                SisterJourneyStep::create([
                    'icon' => $icon, 'title' => $title, 'by_text' => $by, 'text' => $text, 'sort_order' => $i + 1,
                ]);
            }
        }

        if (! SisterValue::query()->exists()) {
            $values = [
                ['shield', 'Trust', 'One family name, one promise of honest service.'],
                ['users', 'Customer first', 'Every company puts people before profit.'],
                ['award', 'Quality', 'Same standard of care across all our services.'],
                ['link', 'Connected', 'Our companies work together to serve you better.'],
            ];
            foreach ($values as $i => [$icon, $title, $text]) {
                SisterValue::create(['icon' => $icon, 'title' => $title, 'text' => $text, 'sort_order' => $i + 1]);
            }
        }
    }
}
