<?php

namespace Database\Seeders;

use App\Models\LocalGuideBooking;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class LocalGuideBookingSeeder extends Seeder
{
    public function run(): void
    {
        if (LocalGuideBooking::query()->exists()) {
            return;
        }

        $rows = [
            [
                'name' => 'Kamrul Islam', 'phone' => '+8801XXX-XXXXXX', 'city' => 'Chennai',
                'language' => 'Bangla', 'plan' => 'Full Day', 'date' => now()->addDays(4)->toDateString(),
                'days' => '3', 'hospital' => 'Apollo Hospitals', 'female' => false,
                'guide' => 'Rafiq Ahmed', 'status' => 'confirmed',
            ],
            [
                'name' => 'Shireen Akter', 'phone' => '+8801XXX-XXXXXX', 'city' => 'Kolkata',
                'language' => 'Bangla', 'plan' => 'Full Stay', 'date' => now()->addDays(9)->toDateString(),
                'days' => '7', 'hospital' => 'Tata Medical Center', 'female' => true,
                'guide' => 'Sumaiya Khan', 'status' => 'new',
            ],
            [
                'name' => 'Mahfuz Alam', 'phone' => '+8801XXX-XXXXXX', 'city' => 'Bangkok',
                'language' => 'English', 'plan' => 'Half Day', 'date' => now()->addDays(14)->toDateString(),
                'days' => '1', 'hospital' => 'Bumrungrad International', 'female' => false,
                'guide' => '', 'status' => 'new',
            ],
        ];

        foreach ($rows as $r) {
            $r['ref'] = 'LG-' . strtoupper(Str::random(6));
            LocalGuideBooking::create($r);
        }
    }
}
