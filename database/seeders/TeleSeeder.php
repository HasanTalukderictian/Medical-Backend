<?php

namespace Database\Seeders;

use App\Models\TeleHighlight;
use App\Models\TeleNotice;
use App\Models\TeleSetting;
use App\Models\TeleStep;
use Illuminate\Database\Seeder;

/**
 * Tele Consultation page er shuru-r lekha (website er sample er motoi).
 * php artisan db:seed --class=TeleSeeder
 * Abar chalaleo duplicate hoy na (list khali thaklei add kore).
 */
class TeleSeeder extends Seeder
{
    public function run(): void
    {
        TeleSetting::current();

        if (! TeleHighlight::exists()) {
            $rows = [
                ['doctor', 'Top Chinese Doctors', 'Specialists are matched based on your condition.'],
                ['file', 'Medical Records First', 'Reports, scans, pathology, labs, and history come first.'],
                ['language', 'Multilingual Coordination', 'We organize, translate, and summarize your case.'],
                ['plane', 'Travel Optional', 'Start online. Travel only if it fits your care.'],
            ];
            foreach ($rows as $i => $r) {
                TeleHighlight::create(['icon' => $r[0], 'title' => $r[1], 'text' => $r[2], 'sort_order' => $i + 1, 'is_active' => true]);
            }
        }

        if (! TeleStep::exists()) {
            $rows = [
                ['Submit Your Medical Records', 'Upload diagnosis reports, imaging, pathology, lab results, treatment plans, and medication history.'],
                ['Case Intake & Medical Summary', 'Our team organizes your documents, translates key information if needed, and prepares a structured case summary.'],
                ['Specialist Review or Consultation', 'Your case is reviewed by a specialist, discussed in a video consultation, or evaluated by a multidisciplinary team.'],
                ['Receive Your Second Opinion', 'You receive a written summary with key observations, treatment considerations, and suggested next steps.'],
                ['Explore Treatment in China, If Suitable', 'If your case may benefit from treatment in China, we help with hospital matching, cost estimates, appointments, and travel.'],
            ];
            foreach ($rows as $i => $r) {
                TeleStep::create(['title' => $r[0], 'text' => $r[1], 'sort_order' => $i + 1, 'is_active' => true]);
            }
        }

        if (! TeleNotice::exists()) {
            $rows = [
                ['Not Emergency Care', 'For urgent symptoms or emergencies, contact local emergency services immediately.'],
                ['Records-Based Review', 'The review depends on the quality and completeness of the medical records provided.'],
                ['Discuss With Your Local Doctor', 'Use the second opinion as an additional perspective for discussion with your treating physician.'],
            ];
            foreach ($rows as $i => $r) {
                TeleNotice::create(['title' => $r[0], 'text' => $r[1], 'sort_order' => $i + 1, 'is_active' => true]);
            }
        }
    }
}
