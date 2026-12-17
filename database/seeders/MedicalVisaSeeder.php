<?php

namespace Database\Seeders;

use App\Models\MedicalVisaSetting;
use App\Models\VisaCountry;
use App\Models\VisaService;
use App\Models\VisaStep;
use Illuminate\Database\Seeder;

/**
 * php artisan db:seed --class=MedicalVisaSeeder
 * Page er lekha + website er ekhonkar country / card / step.
 * Je list e age theke data ache, oita te kichu add kore na (abar chalaleo duplicate hoy na).
 */
class MedicalVisaSeeder extends Seeder
{
    public function run(): void
    {
        MedicalVisaSetting::current();

        $this->fill(VisaCountry::class, $this->countries(), 'countries');
        $this->fill(VisaService::class, $this->services(), 'cards');
        $this->fill(VisaStep::class, $this->steps(), 'steps');
    }

    private function fill(string $model, array $rows, string $label): void
    {
        if ($model::count() > 0) {
            $this->command->info("Medical Visa {$label} already exist. Skipped.");

            return;
        }
        foreach ($rows as $i => $row) {
            $model::create($row + ['is_active' => true, 'sort_order' => $i + 1]);
        }
        $this->command->info('Medical Visa: '.count($rows)." {$label} added.");
    }

    /** [lekha, true = "If applicable"] */
    private function docs(array $rows): array
    {
        return array_map(function ($r) {
            return ['text' => $r[0], 'opt' => $r[1]];
        }, $rows);
    }

    private function countries(): array
    {
        return [
            [
                'name' => 'India',
                'hospitals' => 'Apollo Hospitals, Fortis Healthcare, Max Healthcare',
                'docs' => $this->docs([
                    ['Medical invitation letter from a hospital in India with a specific appointment date', false],
                    ['All original medical documents', false],
                    ['Recent medical reports of the patient', false],
                    ['Medical case summary', true],
                    ['Profession proof of the patient', false],
                    ['Medical attendant documents', true],
                ]),
            ],
            [
                'name' => 'Thailand',
                'hospitals' => 'Bumrungrad Hospital, Bangkok Hospital',
                'docs' => $this->docs([
                    ['Medical appointment letter from a hospital in Thailand', true],
                    ['Recent medical case summary issued by the local hospital', false],
                    ['Recent medical reports of the patient', false],
                    ['Acceptance for treatment / invitation letter from the receiving hospital in Thailand', false],
                    ["Hospital letter confirming the patient's medical condition and necessity of treatment in Thailand", false],
                    ["Accompanying person's name(s) and relationship details", true],
                    ['Air ambulance booking confirmation letter', true],
                    ['Medical letter and action plan', true],
                ]),
            ],
            [
                'name' => 'Malaysia',
                'hospitals' => 'Prince Court Medical Centre, Gleneagles Kuala Lumpur',
                'docs' => $this->docs([
                    ['Medical appointment letter from a hospital in Malaysia', true],
                    ['Recent medical case summary issued by the local hospital', false],
                    ['Recent medical reports of the patient', false],
                    ['Acceptance for treatment / invitation letter from the receiving hospital in Malaysia', false],
                    ["Hospital letter confirming the patient's medical condition and necessity of treatment", false],
                    ["Accompanying person's name(s) and relationship details", true],
                    ['Air ambulance booking confirmation letter', true],
                    ['Medical letter and action plan', true],
                ]),
            ],
            [
                'name' => 'China',
                'hospitals' => 'Beijing United Family Hospital, Shanghai East Hospital',
                'docs' => $this->docs([
                    ['Medical appointment letter from a hospital in China', true],
                    ['Recent medical case summary issued by the local hospital', false],
                    ['Recent medical reports of the patient', false],
                    ['Acceptance for treatment / invitation letter from the receiving hospital in China', false],
                    ["Hospital letter confirming the patient's medical condition and necessity of treatment in China", false],
                    ["Accompanying person's name(s) and relationship details", false],
                    ['Air ambulance travel details', true],
                ]),
            ],
        ];
    }

    private function services(): array
    {
        return [
            ['icon' => 'list', 'title' => 'Document Checklist', 'text' => 'A clear list of every paper you need, so nothing is missed or delayed.'],
            ['icon' => 'mail', 'title' => 'Hospital Invitation Letter', 'text' => 'We coordinate with the hospital to get your appointment and invitation letter.'],
            ['icon' => 'form', 'title' => 'Application Support', 'text' => 'Help filling out visa forms correctly and preparing your file.'],
            ['icon' => 'calendar', 'title' => 'Visa Appointment', 'text' => 'We guide you on booking your visa center or embassy appointment.'],
            ['icon' => 'users', 'title' => 'Companion Visa', 'text' => 'Support for a family member or attendant to travel with the patient.'],
            ['icon' => 'refresh', 'title' => 'Follow-up & Extension', 'text' => 'Guidance if you need to extend your stay or return for follow-up care.'],
        ];
    }

    private function steps(): array
    {
        return [
            ['title' => 'Share Your Case', 'text' => 'Tell us your condition and where you plan to get treatment.'],
            ['title' => 'Get Your Checklist', 'text' => 'We send the exact documents needed for your destination.'],
            ['title' => 'Hospital Letter', 'text' => 'We help arrange your appointment and the hospital invitation letter.'],
            ['title' => 'Apply for Visa', 'text' => 'We review your file and guide you through the application.'],
            ['title' => 'Travel with Confidence', 'text' => 'Get ready for travel, stay, and your hospital arrival.'],
        ];
    }
}
