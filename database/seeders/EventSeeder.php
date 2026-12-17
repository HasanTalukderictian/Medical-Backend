<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Seeder;

/**
 * Website er ager SAMPLE event gula database e boshay (picture chara).
 * Ekbar chalale-i hobe. Table e event thakle kichu kore na.
 * php artisan db:seed --class=EventSeeder
 */
class EventSeeder extends Seeder
{
    public function run(): void
    {
        if (Event::count() > 0) {
            $this->command->info('Events already exist. Nothing added.');

            return;
        }

        $events = [
            [
                'title' => 'Medical Tourism Expo 2026', 'type' => 'Expo', 'mode' => 'In-person',
                'start_at' => '2026-12-11 10:00:00', 'end_at' => '2026-12-14 18:00:00',
                'location' => 'Bashundhara Convention Center, Dhaka', 'city' => 'Dhaka',
                'description' => 'Meet partner hospitals from India, Thailand and Malaysia in one place. Get cost estimates and free consultations.',
                'host' => 'AKBH Medical Team', 'fee' => 'Free', 'seats' => 500, 'booked' => 386, 'attended' => 410,
                'agenda' => ['Hospital stalls open all day', 'Free doctor consultation (11 AM - 4 PM)', 'Visa and travel help desk'],
            ],
            [
                'title' => 'Free Health Screening Camp', 'type' => 'Health Camp', 'mode' => 'In-person',
                'start_at' => '2026-12-20 10:00:00', 'end_at' => '2026-12-20 16:00:00',
                'location' => 'Mirpur, Dhaka', 'city' => 'Dhaka',
                'description' => 'Meet our team, get a basic health check, and learn how to plan treatment at partner hospitals.',
                'host' => 'AKBH Medical Team', 'fee' => 'Free', 'seats' => 150, 'booked' => 142,
                'agenda' => ['Blood pressure and sugar check', 'BMI and eye check', 'One-to-one treatment guidance'],
            ],
            [
                'title' => 'Medical Tourism Info Session', 'type' => 'Webinar', 'mode' => 'Online',
                'start_at' => '2026-12-27 17:00:00', 'end_at' => '2026-12-27 18:30:00',
                'location' => 'Live on Zoom',
                'description' => 'Learn how treatment abroad works: hospitals, visa, cost estimates, and what support you get.',
                'host' => 'Patient Support Desk', 'fee' => 'Free', 'seats' => 300, 'booked' => 120,
                'agenda' => ['How to choose a hospital', 'Visa and documents', 'Live Q&A'],
            ],
            [
                'title' => 'Partner Hospital Visit Program', 'type' => 'Hospital Visit', 'mode' => 'In-person',
                'start_at' => '2027-01-18 09:00:00', 'end_at' => '2027-01-20 17:00:00',
                'location' => 'Chennai, India', 'city' => 'Chennai',
                'description' => 'A guided visit to our partner hospitals to see the facilities and meet the specialists.',
                'host' => 'AKBH Travel Team', 'fee' => 'BDT 15,000', 'seats' => 20, 'booked' => 20,
                'agenda' => ['Day 1: Hospital tour', 'Day 2: Meet the specialists', 'Day 3: City and hotel visit'],
            ],
            [
                'title' => 'Patient & Family Support Workshop', 'type' => 'Workshop', 'mode' => 'In-person',
                'start_at' => '2027-01-25 15:00:00', 'end_at' => '2027-01-25 17:00:00',
                'location' => 'Dhanmondi, Dhaka', 'city' => 'Dhaka',
                'description' => 'Practical guidance for patients and families on preparing documents, travel, and recovery.',
                'host' => 'Patient Support Desk', 'fee' => 'Free', 'seats' => 80, 'booked' => 31,
            ],
            [
                'title' => 'Cancer Awareness Seminar', 'type' => 'Seminar', 'mode' => 'In-person',
                'start_at' => '2026-10-20 14:00:00', 'end_at' => '2026-10-20 17:00:00',
                'location' => 'Dhaka, Bangladesh', 'city' => 'Dhaka',
                'description' => 'Specialists shared early signs, screening, and treatment options in an open Q&A session.',
                'host' => 'Partner Oncology Team', 'fee' => 'Free', 'attended' => 220,
            ],
            [
                'title' => 'Meet the Specialist Webinar', 'type' => 'Webinar', 'mode' => 'Online',
                'start_at' => '2026-09-30 18:00:00', 'end_at' => '2026-09-30 19:00:00',
                'location' => 'Live on Zoom',
                'description' => 'An online session where patients asked questions directly to partner hospital doctors.',
                'host' => 'Partner Hospital Doctors', 'fee' => 'Free', 'attended' => 540,
            ],
            [
                'title' => 'Community Health Camp', 'type' => 'Health Camp', 'mode' => 'In-person',
                'start_at' => '2026-08-15 10:00:00', 'end_at' => '2026-08-15 15:00:00',
                'location' => 'Chattogram, Bangladesh', 'city' => 'Chattogram',
                'description' => 'Free check-ups and guidance for families, together with local doctors and volunteers.',
                'host' => 'AKBH Medical Team', 'fee' => 'Free', 'attended' => 410,
            ],
        ];

        foreach ($events as $e) {
            Event::create($e + ['is_active' => true]);
        }

        $this->command->info(count($events).' events added.');
    }
}
