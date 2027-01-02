<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            TreatmentPlanSeeder::class,
        ]);
        $this->call([
            TreatmentPlanContentSeeder::class,
        ]);
        $this->call([

            TransportContentSeeder::class,
            TransportBookingSeeder::class,
            InterpreterContentSeeder::class,
            InterpreterBookingSeeder::class,
            LocalGuideContentSeeder::class,
            LocalGuideBookingSeeder::class,
        ]);
    }
}
