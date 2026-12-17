<?php

namespace Database\Seeders;

use App\Models\Hospital;
use Illuminate\Database\Seeder;

/**
 * Admin panel er DEMO hospital gula database e boshay (chobi chara).
 * Table e hospital thakle kichu kore na.
 * php artisan db:seed --class=HospitalSeeder
 */
class HospitalSeeder extends Seeder
{
    public function run(): void
    {
        if (Hospital::count() > 0) {
            $this->command->info('Hospitals already exist. Nothing added.');

            return;
        }

        $rows = [
            ['name' => 'Apollo Hospitals', 'country' => 'india', 'city' => 'Chennai', 'beds' => 1000, 'rating' => 4.7, 'founded' => 1983, 'accreditations' => ['JCI', 'NABH'], 'specialties' => ['Cardiology', 'Oncology', 'Transplant'], 'is_featured' => true, 'is_active' => true],
            ['name' => 'Bumrungrad International', 'country' => 'thailand', 'city' => 'Bangkok', 'beds' => 580, 'rating' => 4.8, 'founded' => 1980, 'accreditations' => ['JCI'], 'specialties' => ['Cardiology', 'Orthopedics', 'Neurology'], 'is_featured' => true, 'is_active' => true],
            ['name' => 'Prince Court Medical Centre', 'country' => 'malaysia', 'city' => 'Kuala Lumpur', 'beds' => 277, 'rating' => 4.6, 'founded' => 2007, 'accreditations' => ['MSQH'], 'specialties' => ['Fertility & IVF', 'Oncology'], 'is_featured' => false, 'is_active' => true],
            ['name' => 'Mount Elizabeth Hospital', 'country' => 'singapore', 'city' => 'Singapore', 'beds' => 345, 'rating' => 4.7, 'founded' => 1979, 'accreditations' => ['JCI'], 'specialties' => ['Neurology', 'Cardiology'], 'is_featured' => false, 'is_active' => false],
        ];

        foreach ($rows as $row) {
            Hospital::create($row);
        }

        $this->command->info(count($rows).' hospitals added.');
    }
}
