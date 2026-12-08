<?php

namespace Database\Seeders;

use App\Models\Achievement;
use App\Models\AchievementSetting;
use Illuminate\Database\Seeder;

/**
 * php artisan db:seed --class=AchievementSeeder
 * Heading ar 5 ta card banay (website er Achievements.jsx er motoi).
 * Age thekei thakle kichu bodlay na.
 */
class AchievementSeeder extends Seeder
{
    public function run(): void
    {
        if (! AchievementSetting::query()->exists()) {
            AchievementSetting::create(AchievementSetting::defaults());
        }

        if (Achievement::query()->exists()) {
            return;
        }

        $items = [
            ['countries', 'Countries', 'globe', 10],
            ['cities', 'Cities', 'caduceus', 20],
            ['hospitals', 'Hospitals', 'hospital', 75],
            ['doctors', 'Specialist Doctor', 'doctor', 1000],
            ['stories', 'Success Stories', 'people', 500],
        ];

        foreach ($items as $i => [$slug, $label, $icon, $value]) {
            Achievement::create([
                'slug' => $slug,
                'label' => $label,
                'icon' => $icon,
                'value' => $value,
                'suffix' => '+',
                'sort_order' => $i + 1,
                'is_active' => true,
            ]);
        }
    }
}
