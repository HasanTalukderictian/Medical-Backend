<?php

namespace Database\Seeders;

use App\Models\ConsultationFaq;
use App\Models\ConsultationHighlight;
use App\Models\ConsultationOffer;
use App\Models\ConsultationSetting;
use Illuminate\Database\Seeder;

/**
 * Medical Consultation er shuru-r lekha (website er sample er motoi).
 * php artisan db:seed --class=ConsultationSeeder
 * Abar chalaleo duplicate hobe na (list khali thaklei shudhu add kore).
 */
class ConsultationSeeder extends Seeder
{
    public function run(): void
    {
        ConsultationSetting::current();

        if (ConsultationHighlight::count() === 0) {
            $rows = [
                ['doctor', 'Right Specialist', 'We match your condition with doctors who have the right experience.'],
                ['hospital', 'Trusted Hospitals', 'Choose from carefully selected partner hospitals across Asia.'],
                ['wallet', 'Clear Cost', 'Get a transparent estimate before you decide to travel.'],
                ['support', 'Personal Support', 'A dedicated coordinator stays with you from start to finish.'],
            ];
            foreach ($rows as $i => $r) {
                ConsultationHighlight::create(['icon' => $r[0], 'title' => $r[1], 'text' => $r[2], 'sort_order' => $i + 1, 'is_active' => true]);
            }
        }

        if (ConsultationOffer::count() === 0) {
            $rows = [
                ['file', 'Case Review', 'Our team studies your reports and history so your case is clear before the consultation.'],
                ['doctor', 'Specialist Matching', 'We suggest the most suitable doctors and hospitals for your diagnosis and budget.'],
                ['calendar', 'Appointment Booking', 'We schedule your consultation at a time that works for you, in person or online.'],
                ['wallet', 'Treatment Plan & Cost', 'Receive a clear treatment direction with an estimated cost and stay duration.'],
                ['language', 'Interpreter & Coordinator', 'Language support and a guide who helps you at every visit.'],
                ['heart', 'Follow-up Care', 'We help with follow-up visits and reports after your treatment is done.'],
            ];
            foreach ($rows as $i => $r) {
                ConsultationOffer::create(['icon' => $r[0], 'title' => $r[1], 'text' => $r[2], 'sort_order' => $i + 1, 'is_active' => true]);
            }
        }

        if (ConsultationFaq::count() === 0) {
            $rows = [
                ['Do I need to travel for a consultation?', 'Not always. You can start with an online review or video consultation, and travel only if the doctor recommends treatment abroad.'],
                ['What reports should I bring or send?', 'Your diagnosis reports, lab tests, imaging (X-ray, CT, MRI), previous prescriptions, and treatment history. Our team will tell you if more is needed.'],
                ['How soon can I get an appointment?', 'It depends on the doctor and hospital. After reviewing your case, we confirm the earliest suitable date for you.'],
                ['Is there a fee for guidance?', 'You can contact us to discuss your case first. We explain clearly if any service fee applies before you decide to continue.'],
            ];
            foreach ($rows as $i => $r) {
                ConsultationFaq::create(['question' => $r[0], 'answer' => $r[1], 'sort_order' => $i + 1, 'is_active' => true]);
            }
        }
    }
}
