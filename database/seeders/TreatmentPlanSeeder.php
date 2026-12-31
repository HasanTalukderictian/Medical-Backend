<?php

namespace Database\Seeders;

use App\Models\TreatmentPlan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TreatmentPlanSeeder extends Seeder
{
    public function run(): void
    {
        if (TreatmentPlan::query()->exists()) {
            $this->command->warn('treatment_plans e data ache — seed skip kora holo.');
            return;
        }

        $rows = [
            [
                'needs' => 'Cardiology', 'country' => 'India',
                'hospital' => 'Max Healthcare, New Delhi', 'doctor' => 'Dr. Balbir Singh',
                'est_min' => 440000, 'est_max' => 1650000,
                'patient_name' => 'Rahim Uddin', 'phone' => '+8801XXXXXXXX1',
                'email' => 'rahim.sample@example.com', 'age' => 54,
                'travel' => 'Within 1 month', 'contact_by' => 'WhatsApp',
                'message' => 'Buke byatha, angioplasty lagte pare.',
                'status' => 'new', 'admin_note' => null,
            ],
            [
                'needs' => 'Orthopedics', 'country' => 'India',
                'hospital' => 'Kauvery Hospital, Chennai', 'doctor' => 'Dr. Aravindan Selvaraj',
                'est_min' => 333000, 'est_max' => 1045000,
                'patient_name' => 'Shirin Akter', 'phone' => '+8801XXXXXXXX2',
                'email' => null, 'age' => 61,
                'travel' => 'As soon as possible', 'contact_by' => 'Phone',
                'message' => 'Hatur (knee) replacement dorkar.',
                'status' => 'contacted', 'admin_note' => 'Phone e kotha hoyeche.',
            ],
            [
                'needs' => 'Oncology, Liver & Transplant', 'country' => 'India',
                'hospital' => 'Apollo Hospitals, Chennai', 'doctor' => 'Best available doctor',
                'est_min' => 2530000, 'est_max' => 6600000,
                'patient_name' => 'Jamal Hossain', 'phone' => '+8801XXXXXXXX3',
                'email' => 'jamal.sample@example.com', 'age' => 48,
                'travel' => 'In 2-3 months', 'contact_by' => 'Email',
                'message' => 'Liver er somossa + cancer screening.',
                'status' => 'in_progress', 'admin_note' => 'Hospital theke quote asche.',
            ],
            [
                'needs' => 'Fertility & IVF', 'country' => 'Thailand',
                'hospital' => 'Bumrungrad International Hospital, Bangkok', 'doctor' => 'Dr. Nualphan',
                'est_min' => 446000, 'est_max' => 1606000,
                'patient_name' => 'Tanvir Ahmed', 'phone' => '+8801XXXXXXXX4',
                'email' => 'tn.sample@example.com', 'age' => 34,
                'travel' => 'Within 2 weeks', 'contact_by' => 'WhatsApp',
                'message' => 'IVF er jonno consultation chai.',
                'status' => 'closed', 'admin_note' => 'Treatment shesh.',
            ],
            [
                'needs' => 'Neurosciences', 'country' => 'Malaysia',
                'hospital' => 'Gleneagles Kuala Lumpur', 'doctor' => 'Dr. Tan',
                'est_min' => 720000, 'est_max' => 2880000,
                'patient_name' => 'Abdul Karim', 'phone' => '+8801XXXXXXXX5',
                'email' => null, 'age' => 45,
                'travel' => 'Not sure yet', 'contact_by' => 'WhatsApp',
                'message' => 'Spine surgery niye jante chai.',
                'status' => 'new', 'admin_note' => null,
            ],
        ];

        foreach ($rows as $row) {
            $row['ref']     = 'TP-' . strtoupper(Str::random(6));
            $row['reports'] = [];
            TreatmentPlan::create($row);
        }

        $this->command->info(count($rows) . ' ta sample query seed kora holo.');
    }
}
