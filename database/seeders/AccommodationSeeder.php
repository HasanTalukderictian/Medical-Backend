<?php

namespace Database\Seeders;

use App\Models\AccommodationFaq;
use App\Models\AccommodationFeature;
use App\Models\AccommodationSetting;
use App\Models\AccommodationStay;
use Illuminate\Database\Seeder;

/**
 * Medical Accommodation er shuru-r lekha (website er sample er motoi).
 * php artisan db:seed --class=AccommodationSeeder
 * Abar chalaleo duplicate hobe na (list khali thaklei shudhu add kore).
 */
class AccommodationSeeder extends Seeder
{
    public function run(): void
    {
        AccommodationSetting::current();

        if (AccommodationStay::count() === 0) {
            $stays = [
                ['bed', 'Hospital Guest House', 'Simple, affordable rooms very close to the hospital, ideal for short or long treatment stays.', ['Very close to hospital', 'Budget friendly', 'Basic meals nearby']],
                ['home', 'Serviced Apartment', 'A home-like space with a kitchen and extra room, great for longer treatment and recovery.', ['Kitchen facilities', 'More space & privacy', 'Good for long stays']],
                ['hotel', 'Hotel Room', 'Comfortable hotel stays with daily housekeeping and easy access to transport.', ['Daily housekeeping', 'Easy transport', 'Flexible duration']],
                ['users', 'Family Suite', 'A larger room or suite so the patient and family members can stay together comfortably.', ['Space for companions', 'Comfortable seating', 'Peaceful setting']],
            ];
            foreach ($stays as $i => $s) {
                AccommodationStay::create([
                    'icon' => $s[0], 'title' => $s[1], 'text' => $s[2], 'features' => $s[3],
                    'sort_order' => $i + 1, 'is_active' => true,
                ]);
            }
        }

        if (AccommodationFeature::count() === 0) {
            $features = [
                ['pin', 'Near the Hospital', 'We choose stays close to your hospital to save travel time and effort.'],
                ['shield', 'Clean & Safe', 'Hygienic, safe places that suit patients who are recovering.'],
                ['wheelchair', 'Accessible Options', 'Ground-floor rooms and lift access where available for easy movement.'],
                ['car', 'Easy Transport', 'Pair your stay with airport pick-up and hospital transfers.'],
                ['wallet', 'Clear Pricing', 'You know the cost per night before you confirm. No hidden charges.'],
                ['support', 'Local Support', 'Our team helps you check in and is available if you need anything.'],
            ];
            foreach ($features as $i => $f) {
                AccommodationFeature::create([
                    'icon' => $f[0], 'title' => $f[1], 'text' => $f[2],
                    'sort_order' => $i + 1, 'is_active' => true,
                ]);
            }
        }

        if (AccommodationFaq::count() === 0) {
            $faqs = [
                ['Can my family stay with the patient?', 'Yes. We can arrange rooms, suites, or apartments that comfortably fit the patient and family members or attendants.'],
                ['How far will the stay be from the hospital?', 'We aim to arrange places close to your hospital. The exact distance depends on the city and the options available, and we will tell you before you confirm.'],
                ['Can I stay for a long time at a lower cost?', 'Longer stays often have better rates, especially in serviced apartments. Tell us how long you plan to stay and we will suggest suitable options.'],
                ['What if my treatment takes longer than planned?', 'Let us know as early as possible. We will help you extend your stay or move to a more suitable option.'],
            ];
            foreach ($faqs as $i => $f) {
                AccommodationFaq::create([
                    'question' => $f[0], 'answer' => $f[1],
                    'sort_order' => $i + 1, 'is_active' => true,
                ]);
            }
        }
    }
}
