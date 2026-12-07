<?php

namespace Database\Seeders;

use App\Models\HomePackage;
use App\Models\HomePackageSetting;
use Illuminate\Database\Seeder;

/**
 * php artisan db:seed --class=HomePackageSeeder
 * Heading ar 6 ta package card banay (website er Packages.jsx er motoi).
 * Age thekei thakle kichu bodlay na. Chobi admin panel theke upload korte hobe.
 */
class HomePackageSeeder extends Seeder
{
    public function run(): void
    {
        if (! HomePackageSetting::query()->exists()) {
            HomePackageSetting::create(HomePackageSetting::defaults());
        }

        if (HomePackage::query()->exists()) {
            return;
        }

        $packages = [
            ['cardiology', 'Cardiology', 'heart', '/packages/cardiac-care', true,
                ['Bypass Surgery', 'Angioplasty', 'Valve Replacement', 'ECG & Echo']],
            ['oncology', 'Oncology', 'ribbon', '/packages/cancer-treatment', false,
                ['Chemotherapy', 'Radiation Therapy', 'Bone Marrow Transplant', 'Tumor Surgery']],
            ['orthopaedics', 'Orthopaedics', 'bone', '/packages/knee-replacement', false,
                ['Knee Replacement', 'Hip Replacement', 'Spine Surgery', 'Sports Injury']],
            ['neurology', 'Neurology', 'brain', null, false,
                ['Brain Tumour Surgery', 'Epilepsy Treatment', 'Stroke Rehab', "Parkinson's Care"]],
            ['ophthalmology', 'Ophthalmology', 'eye', null, false,
                ['LASIK Surgery', 'Cataract Surgery', 'Retina Treatment', 'Glaucoma Care']],
            ['fertility', 'Fertility & IVF', 'female', '/packages/ivf-fertility', false,
                ['IVF Treatment', 'IUI', 'Egg Freezing', 'Surrogacy Support']],
        ];

        foreach ($packages as $i => [$slug, $title, $icon, $link, $popular, $items]) {
            HomePackage::create([
                'slug' => $slug,
                'title' => $title,
                'icon' => $icon,
                'link' => $link,
                'is_popular' => $popular,
                'items' => $items,
                'sort_order' => $i + 1,
                'is_active' => true,
            ]);
        }
    }
}
