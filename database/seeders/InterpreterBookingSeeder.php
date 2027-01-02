<?php

namespace Database\Seeders;

use App\Models\InterpreterBooking;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class InterpreterBookingSeeder extends Seeder
{
    public function run(): void
    {
        if (InterpreterBooking::query()->exists()) {
            return;
        }

        $rows = [
            [
                'name' => 'Hasan Talukder', 'phone' => '+8801XXXXXXXX1',
                'from_lang' => 'Bangla', 'to_lang' => 'Tamil', 'mode' => 'person',
                'city' => 'Chennai', 'hospital' => 'Apollo Hospitals',
                'date' => now()->addDays(3)->toDateString(), 'duration' => 'Half day (4 hours)',
                'female' => false, 'notes' => 'Orthopedics consultation, knee surgery.', 'status' => 'new',
            ],
            [
                'name' => 'Rokeya Begum', 'phone' => '+8801XXXXXXXX2',
                'from_lang' => 'Bangla', 'to_lang' => 'Thai', 'mode' => 'video',
                'city' => 'Bangkok', 'hospital' => 'Bumrungrad Hospital',
                'date' => now()->addDays(1)->toDateString(), 'duration' => '1-2 hours',
                'female' => true, 'notes' => 'Online follow-up, prefers female interpreter.', 'status' => 'confirmed',
            ],
            [
                'name' => 'Abdul Karim', 'phone' => '+8801XXXXXXXX3',
                'from_lang' => 'Bangla', 'to_lang' => 'English', 'mode' => 'phone',
                'city' => 'Online (video / phone)', 'hospital' => null,
                'date' => now()->addDays(2)->toDateString(), 'duration' => '30 minutes',
                'female' => false, 'notes' => 'Pharmacy questions.', 'status' => 'in_progress',
            ],
        ];

        foreach ($rows as $row) {
            InterpreterBooking::create($row + ['ref' => 'IP-' . strtoupper(Str::random(6))]);
        }
    }
}
