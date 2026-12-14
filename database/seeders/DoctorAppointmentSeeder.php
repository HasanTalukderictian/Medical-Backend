<?php

namespace Database\Seeders;

use App\Models\AppointmentSetting;
use Illuminate\Database\Seeder;

/**
 * Doctor Appointment page er shuru-r lekha (website er sample er motoi).
 * php artisan db:seed --class=DoctorAppointmentSeeder
 * Abar chalaleo kichu bodlay na (row thakle chhere dey).
 */
class DoctorAppointmentSeeder extends Seeder
{
    public function run(): void
    {
        AppointmentSetting::current();
    }
}
