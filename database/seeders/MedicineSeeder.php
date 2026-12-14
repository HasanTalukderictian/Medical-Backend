<?php

namespace Database\Seeders;

use App\Models\MedicineCategory;
use App\Models\MedicinePillar;
use App\Models\MedicineSetting;
use App\Models\MedicineStep;
use Illuminate\Database\Seeder;

/**
 * Medicine page er shuru-r lekha (website er sample er motoi).
 * php artisan db:seed --class=MedicineSeeder
 * Abar chalaleo duplicate hoy na (list khali thaklei add kore).
 * Phone ar WhatsApp number admin page theke boshabe.
 */
class MedicineSeeder extends Seeder
{
    public function run(): void
    {
        MedicineSetting::current();

        $lists = [
            MedicinePillar::class => [
                ['shield', '100% Authentic & Verified Sourcing', 'Directly procured from licensed pharmacies and hospital networks in Thailand. No grey market, no substitutes.'],
                ['rx', 'Complete Prescription Verification', 'Every order is checked by a pharmacist against a valid prescription before anything is purchased.'],
                ['snow', 'Cold-Chain Handling', 'Temperature-sensitive medicines travel in insulated packs at 2–8°C, with a temperature log.'],
                ['stamp', 'Regulatory Clearance', 'We prepare the import paperwork and handle customs clearance, so your medicine arrives without trouble.'],
            ],
            MedicineStep::class => [
                ['upload', 'Upload prescription', "Send your doctor's prescription and the medicine names."],
                ['rx', 'Verification & quote', 'Our pharmacist checks it and sends you price and delivery time.'],
                ['store', 'Sourced in Thailand', 'We buy from a licensed pharmacy or hospital network.'],
                ['snow', 'Packed & cleared', 'Cold-chain packing, shipping and customs clearance.'],
                ['home', 'Delivered to you', 'Doorstep delivery anywhere in Bangladesh.'],
            ],
            MedicineCategory::class => [
                ['ribbon', 'Cancer medicines', 'Targeted therapy & oral chemotherapy'],
                ['kidney', 'Transplant care', 'Immunosuppressants after transplant'],
                ['syringe', 'Biologics & injectables', 'Cold-chain medicines & vaccines'],
                ['dna', 'Rare diseases', 'Specialised & hard-to-find medicines'],
                ['heart', 'Heart & blood', 'Cardiac and specialised blood medicines'],
                ['brain', 'Neurology', 'Epilepsy, MS & specialist neuro care'],
                ['baby', 'Fertility', 'IVF and hormone medicines'],
                ['liver', 'Liver & hepatitis', 'Antiviral & liver disease medicines'],
            ],
        ];

        foreach ($lists as $model => $rows) {
            if ($model::exists()) {
                continue;
            }
            foreach ($rows as $i => $r) {
                $model::create(['icon' => $r[0], 'title' => $r[1], 'text' => $r[2], 'sort_order' => $i + 1, 'is_active' => true]);
            }
        }
    }
}
