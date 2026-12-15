<?php

namespace Database\Seeders;

use App\Models\CareerJob;
use App\Models\CareerSetting;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

/**
 * php artisan db:seed --class=CareerSeeder
 * Page er lekha + 7 ta demo job (age theke job thakle job add kore na).
 * Deadline par hoye gele job website e dekhabe na — admin theke date bodlao.
 */
class CareerSeeder extends Seeder
{
    public function run(): void
    {
        CareerSetting::current();

        if (CareerJob::count() > 0) {
            $this->command->info('Career jobs already exist. Skipped demo jobs.');

            return;
        }

        foreach ($this->jobs() as $i => $job) {
            $posted = Carbon::parse($job['posted'].' 10:00:00');
            unset($job['posted']);
            $item = new CareerJob($job + ['is_active' => true, 'sort_order' => $i + 1]);
            $item->created_at = $posted;
            $item->updated_at = $posted;
            $item->save();
        }

        $this->command->info('Career page + '.count($this->jobs()).' demo jobs added.');
    }

    private function jobs(): array
    {
        return [
        [
            'title' => 'Medical Tourism Coordinator',
            'department' => 'Operations',
            'location' => 'Dhaka, Bangladesh',
            'type' => 'Full-time',
            'experience' => '2-4 years',
            'salary' => 'BDT 35,000 - 50,000',
            'vacancy' => 2,
            'start_time' => '9:00 AM',
            'end_time' => '6:00 PM',
            'posted' => '2026-11-12',
            'deadline' => '2026-12-31',
            'is_urgent' => true,
            'summary' => 'Plan and manage the full treatment journey of patients travelling abroad, from first enquiry to safe return.',
            'overview' => 'As a Medical Tourism Coordinator you will be the main guide for patients who travel abroad for treatment. You will work with partner hospitals, the visa team and the travel team so every patient gets the right care without stress.',
            'responsibilities' => [
                'Collect patient reports and share them with partner hospitals',
                'Prepare treatment plans and cost estimates for patients',
                'Coordinate visa, tickets, hotel and airport pickup with other teams',
                'Stay in touch with patients and families during treatment',
            ],
            'requirements' => [
                'Bachelor\'s degree in any subject (health or business is a plus)',
                '2+ years in medical tourism, travel or hospital front desk',
                'Good spoken and written English and Bangla',
                'Calm, caring and well organised',
            ],
        ],
        [
            'title' => 'Patient Relationship Executive',
            'department' => 'Patient Care',
            'location' => 'Dhaka, Bangladesh',
            'type' => 'Full-time',
            'experience' => '1-3 years',
            'salary' => 'BDT 25,000 - 35,000',
            'vacancy' => 3,
            'start_time' => '9:00 AM',
            'end_time' => '6:00 PM',
            'posted' => '2026-11-10',
            'deadline' => '2026-12-28',
            'is_urgent' => false,
            'summary' => 'Be the friendly first contact for patients, answer their questions and guide them to the right service.',
            'overview' => 'You will be the first voice patients hear. You will listen to their needs, explain our services in simple words and make sure every patient knows the next step.',
            'responsibilities' => [
                'Answer calls, WhatsApp and walk-in patient enquiries',
                'Explain services, packages and next steps clearly',
                'Book doctor appointments and online consultations',
                'Follow up with patients and keep records updated',
            ],
            'requirements' => [
                'Graduate in any subject',
                '1+ year in customer service or healthcare',
                'Warm communication skills in Bangla and English',
                'Basic computer skills (MS Office, Google Sheets)',
            ],
        ],
        [
            'title' => 'Medical Visa Processing Officer',
            'department' => 'Visa & Travel',
            'location' => 'Dhaka, Bangladesh',
            'type' => 'Full-time',
            'experience' => '2+ years',
            'salary' => 'BDT 30,000 - 45,000',
            'vacancy' => 1,
            'start_time' => '10:00 AM',
            'end_time' => '7:00 PM',
            'posted' => '2026-11-08',
            'deadline' => '2026-12-25',
            'is_urgent' => false,
            'summary' => 'Prepare and check medical visa files for India, Thailand and Malaysia, making sure every document is correct.',
            'overview' => 'You will make sure every patient\'s visa file is complete and correct, so they can travel for treatment on time.',
            'responsibilities' => [
                'Check patient documents and hospital invitation letters',
                'Fill online visa forms and book embassy appointments',
                'Track applications and update patients',
                'Keep up to date with changing visa rules',
            ],
            'requirements' => [
                '2+ years of visa processing experience',
                'Strong attention to detail',
                'Knowledge of Indian medical visa process is a must',
                'Good English writing skills',
            ],
        ],
        [
            'title' => 'International Patient Coordinator',
            'department' => 'Operations',
            'location' => 'Chennai, India',
            'type' => 'Full-time',
            'experience' => '2-5 years',
            'salary' => 'Negotiable',
            'vacancy' => 1,
            'start_time' => '8:00 AM',
            'end_time' => '5:00 PM',
            'posted' => '2026-11-06',
            'deadline' => '2027-01-10',
            'is_urgent' => false,
            'summary' => 'Support our Bangladeshi patients on the ground in Chennai, at the hospital and during their stay.',
            'overview' => 'You will be our team on the ground in Chennai. From the airport to the hospital and back, you will make patients feel safe and looked after.',
            'responsibilities' => [
                'Meet patients on arrival and help with hospital registration',
                'Go with patients to appointments, tests and reports',
                'Help with local stay, food, SIM cards and transport',
                'Send daily updates to the Dhaka team',
            ],
            'requirements' => [
                'Must be able to speak Bangla; Tamil or Hindi is a plus',
                'Experience in a hospital or patient support role',
                'Willing to work flexible hours',
                'Must be living in or ready to move to Chennai',
            ],
        ],
        [
            'title' => 'Medical Interpreter (Bangla - Hindi)',
            'department' => 'Patient Care',
            'location' => 'Kolkata, India',
            'type' => 'Part-time',
            'experience' => '1+ years',
            'salary' => 'Per visit / hourly',
            'vacancy' => 2,
            'start_time' => 'Flexible',
            'end_time' => 'Flexible',
            'posted' => '2026-11-03',
            'deadline' => '2027-01-15',
            'is_urgent' => false,
            'summary' => 'Help patients and doctors understand each other clearly during consultations and treatment.',
            'overview' => 'You will help patients and doctors talk to each other clearly, so no detail about the treatment is missed.',
            'responsibilities' => [
                'Interpret between patients and doctors during visits',
                'Explain prescriptions and care instructions simply',
                'Keep all patient information private',
            ],
            'requirements' => [
                'Fluent in Bangla, Hindi and basic English',
                'Basic knowledge of medical words',
                'Friendly and patient personality',
            ],
        ],
        [
            'title' => 'Digital Marketing Executive',
            'department' => 'Marketing',
            'location' => 'Remote / Hybrid',
            'type' => 'Remote',
            'experience' => '1-3 years',
            'salary' => 'BDT 25,000 - 40,000',
            'vacancy' => 1,
            'start_time' => '10:00 AM',
            'end_time' => '6:00 PM',
            'posted' => '2026-11-01',
            'deadline' => '2026-12-30',
            'is_urgent' => false,
            'summary' => 'Grow our online presence with helpful content, social media and ads that reach patients who need us.',
            'overview' => 'You will help more patients find us online with clear, honest and helpful content.',
            'responsibilities' => [
                'Plan and post content on Facebook, Instagram and YouTube',
                'Run and track Facebook and Google ad campaigns',
                'Write simple blog posts and patient stories',
                'Report monthly results and ideas to improve',
            ],
            'requirements' => [
                '1+ year in social media or digital marketing',
                'Basic design skills (Canva or similar)',
                'Good Bangla and English writing',
                'Healthcare marketing experience is a plus',
            ],
        ],
        [
            'title' => 'Customer Support Executive (Night Shift)',
            'department' => 'Customer Support',
            'location' => 'Dhaka, Bangladesh',
            'type' => 'Full-time',
            'experience' => '0-2 years',
            'salary' => 'BDT 20,000 - 28,000',
            'vacancy' => 2,
            'start_time' => '10:00 PM',
            'end_time' => '6:00 AM',
            'posted' => '2026-10-30',
            'deadline' => '2026-12-20',
            'is_urgent' => false,
            'summary' => 'Keep our 24/7 helpline running at night and help patients who are already abroad for treatment.',
            'overview' => 'You will keep our helpline open at night, so patients abroad always have someone to talk to.',
            'responsibilities' => [
                'Answer night-time calls and messages from patients',
                'Pass urgent issues to the right team quickly',
                'Log every call in our system',
            ],
            'requirements' => [
                'HSC or graduate',
                'Freshers are welcome to apply',
                'Comfortable working night shifts',
                'Clear and polite phone voice',
            ],
        ],
        ];
    }
}
