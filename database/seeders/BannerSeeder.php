<?php

namespace Database\Seeders;

use App\Models\BannerSetting;
use Illuminate\Database\Seeder;

/**
 * php artisan db:seed --class=BannerSeeder
 * Banner er lekha default diye banay (website er Banner.jsx er motoi).
 * Age thekei thakle kichu bodlay na. Slide er chobi admin panel theke upload korte hobe.
 */
class BannerSeeder extends Seeder
{
    public function run(): void
    {
        if (! BannerSetting::query()->exists()) {
            BannerSetting::create(BannerSetting::defaults());
        }
    }
}
