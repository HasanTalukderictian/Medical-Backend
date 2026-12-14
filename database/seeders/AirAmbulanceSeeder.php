<?php

namespace Database\Seeders;

use App\Models\AirAmbulanceBenefit;
use App\Models\AirAmbulanceService;
use App\Models\AirAmbulanceSetting;
use App\Models\AirAmbulanceStep;
use Illuminate\Database\Seeder;

/**
 * Air Ambulance page er shuru-r lekha (website er sample er motoi).
 * php artisan db:seed --class=AirAmbulanceSeeder
 * Abar chalaleo duplicate hoy na (list khali thaklei add kore).
 * Hotline number admin page theke boshabe.
 */
class AirAmbulanceSeeder extends Seeder
{
    public function run(): void
    {
        AirAmbulanceSetting::current();

        if (! AirAmbulanceService::exists()) {
            $rows = [
                ['plane', 'International Transfer', 'A fully equipped aircraft takes you from your home country to the hospital abroad.', ['Bangladesh to India, Thailand & more', 'ICU-level equipment', 'Immigration help included']],
                ['pin', 'Domestic Transfer', 'Fast transfer between cities inside the country, such as from a district hospital to Dhaka.', ['City-to-city flights', 'Ambulance at both ends', 'Quick arrangement']],
                ['bed', 'Stretcher on Airline', 'A lower-cost option for stable patients, using a stretcher on a scheduled commercial flight.', ['For stable patients', 'Medical escort', 'More affordable']],
                ['pulse', 'Medical Escort', 'A doctor or nurse travels with the patient on a regular flight to give care on the way.', ['Doctor or nurse', 'Oxygen & medicines', 'Door-to-door help']],
            ];
            foreach ($rows as $i => $r) {
                AirAmbulanceService::create(['icon' => $r[0], 'title' => $r[1], 'text' => $r[2], 'features' => $r[3], 'sort_order' => $i + 1, 'is_active' => true]);
            }
        }

        if (! AirAmbulanceBenefit::exists()) {
            $rows = [
                ['clock', 'Fast Response', 'We start arranging your flight as soon as you contact us, day or night.'],
                ['pulse', 'Trained Medical Crew', 'Experienced doctors and nurses look after the patient throughout the flight.'],
                ['plane', 'Fully Equipped Aircraft', 'Ventilator, monitors, oxygen, and emergency medicines on board.'],
                ['doc', 'Paperwork Handled', 'We help with permits, medical reports, and hospital acceptance letters.'],
                ['wallet', 'Clear Pricing', 'You get a full quote before you confirm. No hidden charges.'],
                ['users', 'Family Can Travel', 'Where space allows, a family member can fly with the patient.'],
            ];
            foreach ($rows as $i => $r) {
                AirAmbulanceBenefit::create(['icon' => $r[0], 'title' => $r[1], 'text' => $r[2], 'sort_order' => $i + 1, 'is_active' => true]);
            }
        }

        if (! AirAmbulanceStep::exists()) {
            $rows = [
                ['Contact Us', "Share the patient's condition, location, and destination hospital."],
                ['Get a Plan & Quote', 'Our medical team reviews the case and sends a flight plan with the cost.'],
                ['Fly Safely', 'We pick up the patient, fly, and hand over to the hospital team.'],
            ];
            foreach ($rows as $i => $r) {
                AirAmbulanceStep::create(['title' => $r[0], 'text' => $r[1], 'sort_order' => $i + 1, 'is_active' => true]);
            }
        }
    }
}
