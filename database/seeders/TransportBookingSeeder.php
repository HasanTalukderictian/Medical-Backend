<?php

namespace Database\Seeders;

use App\Models\TransportBooking;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TransportBookingSeeder extends Seeder
{
    public function run(): void
    {
        if (TransportBooking::query()->exists()) {
            return; // already seeded
        }

        $rows = [
            [
                'trip' => 'airport', 'patient' => 'Hasan Talukder', 'phone' => '+8801XXXXXXXX1',
                'city' => 'Chennai', 'hospital' => 'Apollo Hospitals',
                'pickup' => 'Chennai Airport (MAA)', 'drop' => 'Hotel near Apollo',
                'date' => now()->addDays(3)->toDateString(), 'time' => '10:30', 'flight' => 'BG 097',
                'mobility' => 'wheelchair', 'vehicle' => 'van', 'companions' => 2,
                'notes' => 'Patient uses a wheelchair, needs airline assistance.', 'status' => 'new',
            ],
            [
                'trip' => 'hospital', 'patient' => 'Rokeya Begum', 'phone' => '+8801XXXXXXXX2',
                'city' => 'Bangkok', 'hospital' => 'Bumrungrad Hospital',
                'pickup' => 'Hotel Silom', 'drop' => 'Bumrungrad Hospital',
                'date' => now()->addDays(1)->toDateString(), 'time' => '09:00', 'flight' => null,
                'mobility' => 'walk', 'vehicle' => 'sedan', 'companions' => 1,
                'notes' => 'Daily chemotherapy, 5 days.', 'status' => 'confirmed',
            ],
            [
                'trip' => 'discharge', 'patient' => 'Abdul Karim', 'phone' => '+8801XXXXXXXX3',
                'city' => 'Kuala Lumpur', 'hospital' => 'Prince Court Medical Centre',
                'pickup' => 'Prince Court Medical Centre', 'drop' => 'KLIA (KUL)',
                'date' => now()->addDays(6)->toDateString(), 'time' => '15:00', 'flight' => 'MH 196',
                'mobility' => 'stretcher', 'vehicle' => 'ambulance', 'companions' => 1,
                'notes' => 'Post-surgery, needs stretcher and oxygen.', 'status' => 'in_progress',
            ],
        ];

        foreach ($rows as $row) {
            TransportBooking::create($row + ['ref' => 'TR-' . strtoupper(Str::random(6))]);
        }
    }
}
