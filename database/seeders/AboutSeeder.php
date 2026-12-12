<?php

namespace Database\Seeders;

use App\Models\AboutPoint;
use App\Models\AboutReason;
use App\Models\AboutSetting;
use App\Models\AboutStat;
use Illuminate\Database\Seeder;

/**
 * php artisan db:seed --class=AboutSeeder
 * Website er About.jsx er lekha diye shuru kore. Age thekei data thakle oi ongsho bodlay na.
 * Chobi admin panel theke upload korte hobe (na thakle website nijer chobi dekhay).
 */
class AboutSeeder extends Seeder
{
    public function run(): void
    {
        if (! AboutSetting::query()->exists()) {
            AboutSetting::create(AboutSetting::defaults());
        }

        if (! AboutStat::query()->exists()) {
            $stats = [
                [5000, '+', 'Patients Assisted'],
                [50, '+', 'Partner Hospitals'],
                [5, '', 'Countries Covered'],
                [10, '+', 'Medical Services'],
            ];
            foreach ($stats as $i => [$value, $suffix, $label]) {
                AboutStat::create(['value' => $value, 'suffix' => $suffix, 'label' => $label, 'sort_order' => $i + 1]);
            }
        }

        if (! AboutPoint::query()->exists()) {
            $points = [
                'Transparent and affordable treatment plans',
                'Fully guided journey from consultation to follow-up',
                'Visa, travel, stay, and hospital coordination in one place',
                'Dedicated support in your own language',
            ];
            foreach ($points as $i => $text) {
                AboutPoint::create(['text' => $text, 'sort_order' => $i + 1]);
            }
        }

        if (! AboutReason::query()->exists()) {
            $reasons = [
                ['shield', 'Trusted Hospitals', 'We work with carefully selected hospitals and specialists across Asia, so you can choose with confidence.'],
                ['wallet', 'Transparent Pricing', 'Clear cost estimates before you travel. No hidden charges, and no surprises along the way.'],
                ['route', 'End-to-End Guidance', 'From the first consultation and visa to travel, stay, and follow-up, we handle every step with you.'],
                ['heart', 'Patient-First Care', 'Every patient is treated with empathy, dignity, and respect, whatever their financial background.'],
            ];
            foreach ($reasons as $i => [$icon, $title, $text]) {
                AboutReason::create(['icon' => $icon, 'title' => $title, 'text' => $text, 'sort_order' => $i + 1]);
            }
        }
    }
}
