<?php

namespace Database\Seeders;

use App\Models\LgSetting;
use App\Models\LgCity;
use App\Models\LgJourney;
use App\Models\LgTrust;
use App\Models\LgHelp;
use App\Models\LgDay;
use App\Models\LgGuide;
use App\Models\LgPlan;
use App\Models\LgFaq;
use Illuminate\Database\Seeder;

class LocalGuideContentSeeder extends Seeder
{
    public function run(): void
    {
        /* ---------------- settings ---------------- */
        LgSetting::updateOrCreate(['id' => 1], [
            'hero_badge'     => 'Local Guide Service',
            'hero_title'     => 'A friendly local by your side,',
            'hero_highlight' => 'every step of treatment',
            'hero_text'      => 'New city, new language, a big hospital. Our Bangla-speaking local guides help you with hospital visits, paperwork, food, SIM cards and everything in between, so your family feels at home.',
            'hero_image'     => 'https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?auto=format&fit=crop&w=1000&q=80',

            'contact_phone'      => '+8801XXX-XXXXXX',
            'contact_phone_link' => 'tel:+8801XXXXXXXXX',
            'contact_whatsapp'   => 'https://wa.me/8801XXXXXXXXX',

            'float_init'  => 'RA',
            'float_name'  => 'Rafiq is ready',
            'float_sub'   => 'Your guide in Chennai 🇮🇳',
            'float_langs' => ['Bangla', 'English', 'Hindi'],
            'float_route' => 'Cardiology, 3rd floor',
            'float_verified_title' => 'Verified & trained',
            'float_verified_sub'   => 'Hospital-ready guides',
            'journey_tag' => 'Your care journey',
            'dest_label'  => 'Destinations',

            'helps_eyebrow' => 'How a guide helps',
            'helps_title'   => 'More than directions, real everyday help',
            'helps_text'    => 'Your guide takes care of the small things, so you can focus on getting better.',

            'day_eyebrow' => 'A day with your guide',
            'day_title'   => "Here's what a typical hospital day looks like",
            'day_text'    => 'Every plan is shaped around your appointments. Your guide keeps the day calm and on time.',
            'day_image'   => 'https://images.unsplash.com/photo-1488646953014-85cb44e25828?auto=format&fit=crop&w=800&q=80',
            'day_note'    => 'All guides are verified and trained to support patients.',

            'guides_eyebrow' => 'Meet our guides',
            'guides_title'   => 'Local experts who speak your language',
            'guides_text'    => 'Choose a guide or let us match one to your hospital and city.',

            'plans_eyebrow' => 'Simple pricing',
            'plans_title'   => 'Pick a plan that fits your schedule',
            'plans_text'    => 'Sample prices in USD. The final price depends on city and hours.',

            'book_eyebrow' => 'Book a guide',
            'book_title'   => 'Tell us when and where you need help',
            'book_text'    => 'We match you with a guide who knows your hospital and speaks your language, then confirm on WhatsApp.',
            'book_points'  => [
                'Matched to your hospital & language',
                'Female guide on request',
                'Verified & trained guides',
            ],

            'faq_eyebrow' => 'FAQ',
            'faq_title'   => 'Good to know',
        ]);

        /* ---------------- destination cities ---------------- */
        $cities = [
            ['name' => 'Chennai', 'country' => 'India', 'flag' => '🇮🇳'],
            ['name' => 'Delhi NCR', 'country' => 'India', 'flag' => '🇮🇳'],
            ['name' => 'Kolkata', 'country' => 'India', 'flag' => '🇮🇳'],
            ['name' => 'Bangkok', 'country' => 'Thailand', 'flag' => '🇹🇭'],
            ['name' => 'Kuala Lumpur', 'country' => 'Malaysia', 'flag' => '🇲🇾'],
        ];
        foreach ($cities as $i => $c) {
            LgCity::updateOrCreate(['name' => $c['name']], $c + ['sort_order' => $i, 'is_active' => true]);
        }

        /* ---------------- journey steps ---------------- */
        $journey = [
            ['icon' => 'plane', 'label' => 'Airport arrival'],
            ['icon' => 'bed', 'label' => 'Check-in at stay'],
            ['icon' => 'hospital', 'label' => 'Hospital & doctor'],
            ['icon' => 'heart', 'label' => 'Recover & fly home'],
        ];
        foreach ($journey as $i => $j) {
            LgJourney::updateOrCreate(['label' => $j['label']], $j + ['sort_order' => $i, 'is_active' => true]);
        }

        /* ---------------- trust stats ---------------- */
        $trust = [
            ['value' => '40+', 'label' => 'Trained guides'],
            ['value' => '5',   'label' => 'Cities'],
            ['value' => '4.8', 'label' => 'Patient rating'],
        ];
        foreach ($trust as $i => $t) {
            LgTrust::updateOrCreate(['label' => $t['label']], $t + ['sort_order' => $i, 'is_active' => true]);
        }

        /* ---------------- helps ---------------- */
        $helps = [
            ['icon' => 'hospital', 'title' => 'Hospital navigation', 'text' => 'Finds the right desk, floor and doctor\'s room so you never get lost.'],
            ['icon' => 'doc', 'title' => 'Registration & billing', 'text' => 'Helps with forms, payments, insurance papers and getting reports.'],
            ['icon' => 'pill', 'title' => 'Pharmacy & tests', 'text' => 'Takes you to the pharmacy, lab and scan centre on time.'],
            ['icon' => 'sim', 'title' => 'SIM card & currency', 'text' => 'Helps you buy a local SIM and change money at fair rates.'],
            ['icon' => 'food', 'title' => 'Food & daily needs', 'text' => 'Shows you halal restaurants, grocery shops and markets nearby.'],
            ['icon' => 'map', 'title' => 'City tour on rest days', 'text' => 'Light sightseeing and shopping when your doctor says it is okay.'],
        ];
        foreach ($helps as $i => $h) {
            LgHelp::updateOrCreate(['title' => $h['title']], $h + ['sort_order' => $i, 'is_active' => true]);
        }

        /* ---------------- day timeline ---------------- */
        $day = [
            ['time' => '08:00', 'title' => 'Pick-up from your stay', 'text' => "Your guide meets you at the hotel lobby with the day's plan."],
            ['time' => '09:00', 'title' => 'Hospital registration', 'text' => 'Help at the international patient desk and with forms.'],
            ['time' => '10:30', 'title' => 'Doctor consultation', 'text' => 'Guide waits with you, helps with directions and next steps.'],
            ['time' => '13:00', 'title' => 'Lunch & pharmacy', 'text' => 'A clean halal meal, then medicines from the pharmacy.'],
            ['time' => '15:00', 'title' => 'Tests & reports', 'text' => 'Lab or scan visits, and collecting reports on time.'],
            ['time' => '18:00', 'title' => 'Back to your stay', 'text' => 'Drop-off and a quick plan for tomorrow.'],
        ];
        foreach ($day as $i => $d) {
            LgDay::updateOrCreate(['title' => $d['title']], $d + ['sort_order' => $i, 'is_active' => true]);
        }

        /* ---------------- guides ---------------- */
        $guides = [
            ['name' => 'Rafiq Ahmed', 'city' => 'Chennai', 'languages' => ['Bangla', 'English', 'Tamil'], 'years' => 7, 'rating' => 4.9, 'trips' => 640, 'focus' => 'Apollo & MGM hospital area', 'female' => false],
            ['name' => 'Sumaiya Khan', 'city' => 'Kolkata', 'languages' => ['Bangla', 'Hindi', 'English'], 'years' => 5, 'rating' => 4.8, 'trips' => 410, 'focus' => 'Tata Medical & AMRI area', 'female' => true],
            ['name' => 'Arjun Mehta', 'city' => 'Delhi NCR', 'languages' => ['Hindi', 'English', 'Bangla'], 'years' => 6, 'rating' => 4.8, 'trips' => 520, 'focus' => 'Fortis, Max & Medanta area', 'female' => false],
            ['name' => 'Nita Somchai', 'city' => 'Bangkok', 'languages' => ['Thai', 'English'], 'years' => 8, 'rating' => 4.9, 'trips' => 700, 'focus' => 'Bumrungrad & Sukhumvit area', 'female' => true],
            ['name' => 'Hafiz Rahman', 'city' => 'Kuala Lumpur', 'languages' => ['Malay', 'English', 'Bangla'], 'years' => 4, 'rating' => 4.7, 'trips' => 300, 'focus' => 'Prince Court & KLCC area', 'female' => false],
            ['name' => 'Tanvir Hasan', 'city' => 'Chennai', 'languages' => ['Bangla', 'English', 'Hindi'], 'years' => 3, 'rating' => 4.7, 'trips' => 220, 'focus' => 'Kauvery & Vadapalani area', 'female' => false],
        ];
        foreach ($guides as $i => $g) {
            LgGuide::updateOrCreate(['name' => $g['name']], $g + ['sort_order' => $i, 'is_active' => true]);
        }

        /* ---------------- plans ---------------- */
        $plans = [
            ['name' => 'Half Day', 'price' => 15, 'unit' => '/ 4 hours', 'items' => ['One hospital visit', 'Registration help', 'Pharmacy run'], 'icon' => 'clock', 'popular' => false],
            ['name' => 'Full Day', 'price' => 25, 'unit' => '/ 8 hours', 'items' => ['Hospital visit + tests', 'Lunch & shopping help', 'SIM & currency help', 'WhatsApp support'], 'icon' => 'sun', 'popular' => true],
            ['name' => 'Full Stay', 'price' => 140, 'unit' => '/ week', 'items' => ['Daily guide support', 'All hospital visits', 'City tour on a rest day', '24/7 phone support'], 'icon' => 'calendar', 'popular' => false],
        ];
        foreach ($plans as $i => $p) {
            LgPlan::updateOrCreate(['name' => $p['name']], $p + ['sort_order' => $i, 'is_active' => true]);
        }

        /* ---------------- faqs ---------------- */
        $faqs = [
            ['question' => 'Is a local guide the same as an interpreter?', 'answer' => 'A local guide helps you move around the hospital and city and handle daily tasks. Many guides speak Bangla, but for detailed medical talks with doctors we recommend a trained medical interpreter.'],
            ['question' => 'Can I ask for a female guide?', 'answer' => 'Yes. Tell us when you book and we will try to arrange a female guide in your city.'],
            ['question' => 'Do guides travel with us in the car?', 'answer' => 'Yes, your guide can ride with you. Transport is booked separately through our Pick & Drop or local transport service.'],
            ['question' => 'How do I pay?', 'answer' => 'We confirm the price before your trip. You can pay in advance or on arrival, depending on the plan.'],
        ];
        foreach ($faqs as $i => $f) {
            LgFaq::updateOrCreate(['question' => $f['question']], $f + ['sort_order' => $i, 'is_active' => true]);
        }
    }
}
