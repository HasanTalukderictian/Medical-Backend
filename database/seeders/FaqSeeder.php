<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\FaqCategory;
use App\Models\FaqSetting;
use Illuminate\Database\Seeder;

/**
 * FAQ er shuru-r lekha (website er sample er motoi).
 * php artisan db:seed --class=FaqSeeder
 * Abar chalaleo duplicate hobe na (category khali thaklei shudhu add kore).
 */
class FaqSeeder extends Seeder
{
    public function run(): void
    {
        FaqSetting::current();

        if (FaqCategory::count() > 0) {
            return;
        }

        $data = [
            'General' => [
                ['What is medical tourism?', 'Medical tourism means travelling to another city or country to receive medical treatment. Patients usually choose it to access specialist doctors, advanced technology, shorter waiting times, or more affordable care.'],
                ['How does Akashbari Medical help me?', 'We guide you through the whole journey: understanding your reports, suggesting suitable hospitals and doctors, arranging appointments, helping with the visa, travel and stay, and supporting you until follow-up.'],
            ],
            'Treatment & Hospitals' => [
                ['Which countries and hospitals do you work with?', 'We work with partner hospitals in Bangladesh, India, Thailand, Malaysia, and China. You can browse the Hospitals menu to see the options for each country.'],
                ['Can I get a second opinion without travelling?', 'Yes. You can share your reports for an online review or a video consultation with a specialist, and decide about travel only if it is suitable for your care.'],
            ],
            'Visa & Travel' => [
                ['Do you help with the medical visa?', 'Yes. We help you prepare the required documents and guide you through the medical visa process. Final approval depends on the embassy or authority of the destination country.'],
                ['Can a family member travel with me?', 'In most cases a companion or attendant can travel with the patient. The rules depend on the destination country, and we will guide you on what is needed.'],
            ],
            'Cost & Payment' => [
                ['How much will my treatment cost?', 'Cost depends on your condition, the hospital, the treatment plan, and the length of stay. After reviewing your reports we share a clear estimate so you know what to expect.'],
                ['Are there any hidden charges?', 'We aim to be fully transparent. We explain what an estimate includes and what may cost extra, so there are no surprises later.'],
            ],
            'Support & Stay' => [
                ['Will someone help me in my own language?', 'Yes. We provide patient support and interpreter assistance so you can understand your doctors and communicate comfortably during your treatment.'],
                ['Do you arrange accommodation near the hospital?', "Yes. We can arrange medical accommodation close to the hospital that suits your budget and your family's needs."],
            ],
        ];

        $c = 0;
        $q = 0;
        foreach ($data as $name => $items) {
            $category = FaqCategory::create(['name' => $name, 'sort_order' => ++$c, 'is_active' => true]);
            foreach ($items as $item) {
                Faq::create([
                    'faq_category_id' => $category->id,
                    'question' => $item[0],
                    'answer' => $item[1],
                    'sort_order' => ++$q,
                    'is_active' => true,
                ]);
            }
        }
    }
}
