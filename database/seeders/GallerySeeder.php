<?php

namespace Database\Seeders;

use App\Models\GalleryCategory;
use App\Models\GallerySetting;
use Illuminate\Database\Seeder;

/**
 * php artisan db:seed --class=GallerySeeder
 * Website er Gallery.jsx er lekha ar category diye shuru kore. Age thekei data thakle bodlay na.
 * Photo gula admin panel (Media > Gallery) theke upload korte hobe.
 */
class GallerySeeder extends Seeder
{
    public function run(): void
    {
        if (! GallerySetting::query()->exists()) {
            GallerySetting::create(GallerySetting::defaults());
        }

        if (! GalleryCategory::query()->exists()) {
            foreach (['Hospitals', 'Patient Care', 'Events'] as $i => $name) {
                GalleryCategory::create([
                    'name' => $name,
                    'slug' => GalleryCategory::uniqueSlug($name),
                    'sort_order' => $i + 1,
                    'is_active' => true,
                ]);
            }
        }
    }
}
