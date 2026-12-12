<?php

namespace Database\Seeders;

use App\Models\TeamDepartment;
use App\Models\TeamMember;
use App\Models\TeamSetting;
use App\Models\TeamValue;
use Illuminate\Database\Seeder;

/**
 * php artisan db:seed --class=TeamSeeder
 * Website er Team.jsx er demo data diye shuru kore. Age thekei data thakle oi ongsho bodlay na.
 * Chobi admin panel theke upload korte hobe (na thakle naam er akkhor dekhay).
 */
class TeamSeeder extends Seeder
{
    public function run(): void
    {
        if (! TeamSetting::query()->exists()) {
            TeamSetting::create(TeamSetting::defaults());
        }

        if (! TeamDepartment::query()->exists()) {
            foreach (['care' => 'Patient Care', 'medical' => 'Medical Team', 'travel' => 'Visa & Travel', 'abroad' => 'International Desk', 'support' => 'Support & Admin'] as $slug => $name) {
                TeamDepartment::create(['slug' => $slug, 'name' => $name, 'sort_order' => TeamDepartment::count() + 1]);
            }
        }

        if (! TeamMember::query()->exists()) {
            $leaders = [
                ['Md. Kamal Hossain', 'Founder & Managing Director',
                    'Started Akashbari Medical with one simple goal: no patient from Bangladesh should feel alone when they go abroad for treatment. Leads partnerships and company strategy.',
                    'Every patient is family. We stay with them from the first call until they are home.'],
                ['Dr. Farhana Rahman', 'Medical Director',
                    'A physician with years of clinical experience. Reviews patient reports, guides treatment choices, and works with partner hospitals on care quality.',
                    'The right hospital and the right doctor make all the difference.'],
                ['Tanvir Ahmed', 'Head of Operations',
                    'Runs visa, travel, accommodation, and on-ground support so every trip goes smoothly. Manages our teams in Bangladesh and abroad.',
                    'Good planning means patients can focus only on getting better.'],
            ];
            foreach ($leaders as $i => [$name, $role, $bio, $quote]) {
                TeamMember::create(['type' => 'leader', 'name' => $name, 'role' => $role, 'bio' => $bio, 'quote' => $quote, 'sort_order' => $i + 1]);
            }

            $dept = TeamDepartment::pluck('id', 'slug');
            $members = [
                ['Nusrat Jahan', 'Senior Patient Coordinator', 'care', 'Dhaka', ['Bangla', 'English', 'Hindi']],
                ['Arif Hasan', 'Patient Coordinator', 'care', 'Chattogram', ['Bangla', 'English']],
                ['Sadia Islam', 'Patient Relations Executive', 'care', 'Dhaka', ['Bangla', 'English']],
                ['Dr. Mahmudul Hasan', 'Medical Officer', 'medical', 'Dhaka', ['Bangla', 'English']],
                ['Dr. Shirin Akter', 'Medical Report Reviewer', 'medical', 'Dhaka', ['Bangla', 'English']],
                ['Rakib Chowdhury', 'Visa Specialist', 'travel', 'Dhaka', ['Bangla', 'English']],
                ['Mitu Sultana', 'Ticketing & Travel Executive', 'travel', 'Sylhet', ['Bangla', 'English']],
                ['Sourav Das', 'International Coordinator', 'abroad', 'Kolkata, India', ['Bangla', 'Hindi', 'English']],
                ['Priya Nair', 'Hospital Liaison', 'abroad', 'Chennai, India', ['Tamil', 'Hindi', 'English']],
                ['Anan Chaiyaporn', 'Patient Assistant', 'abroad', 'Bangkok, Thailand', ['Thai', 'English']],
                ['Habibur Rahman', 'Accounts & Admin', 'support', 'Dhaka', ['Bangla', 'English']],
                ['Farzana Yasmin', 'Customer Support Lead', 'support', 'Dhaka', ['Bangla', 'English']],
            ];
            foreach ($members as $i => [$name, $role, $d, $city, $langs]) {
                TeamMember::create([
                    'type' => 'member', 'name' => $name, 'role' => $role, 'department_id' => $dept[$d] ?? null,
                    'city' => $city, 'languages' => $langs, 'sort_order' => $i + 1,
                ]);
            }
        }

        if (! TeamValue::query()->exists()) {
            $values = [
                ['heart', 'Care like family', 'We treat every patient the way we would want our own parents treated.'],
                ['shield', 'Honest advice', 'Clear costs and real options. We never push a hospital for profit.'],
                ['clock', 'Always available', 'Someone from our team is reachable 24/7, wherever you are.'],
                ['globe', 'With you abroad', 'Our people on the ground help you at the airport, hotel, and hospital.'],
            ];
            foreach ($values as $i => [$icon, $title, $text]) {
                TeamValue::create(['icon' => $icon, 'title' => $title, 'text' => $text, 'sort_order' => $i + 1]);
            }
        }
    }
}
