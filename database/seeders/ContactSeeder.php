<?php

namespace Database\Seeders;

use App\Models\ContactPerk;
use App\Models\ContactSetting;
use Illuminate\Database\Seeder;

/**
 * Contact page er shuru-r lekha (website er Contact.jsx er motoi).
 * php artisan db:seed --class=ContactSeeder
 * Abar chalaleo duplicate hoy na.
 * Phone, WhatsApp, email ar address admin page theke boshabe.
 */
class ContactSeeder extends Seeder
{
    public function run(): void
    {
        ContactSetting::current();

        if (! ContactPerk::exists()) {
            $rows = [
                ['Quick Response', 'We reply to every message as soon as possible.'],
                ['Free Guidance', 'Get clear advice on hospitals, cost, and next steps.'],
                ['Fully Confidential', 'Your medical information stays private and safe.'],
            ];
            foreach ($rows as $i => $r) {
                ContactPerk::create(['title' => $r[0], 'text' => $r[1], 'sort_order' => $i + 1, 'is_active' => true]);
            }
        }
    }
}
