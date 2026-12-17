<?php

namespace Database\Seeders;

use App\Models\AirTicketRoute;
use App\Models\AirTicketSetting;
use App\Models\AirTicketStep;
use Illuminate\Database\Seeder;

/**
 * php artisan db:seed --class=AirTicketSeeder
 * Page er lekha + city list + website er ekhonkar route / step.
 * Je list e age theke data ache, oita te kichu add kore na (abar chalaleo duplicate hoy na).
 */
class AirTicketSeeder extends Seeder
{
    public function run(): void
    {
        AirTicketSetting::current();

        $this->fill(AirTicketRoute::class, [
            ['city' => 'Delhi', 'country' => 'India'],
            ['city' => 'Chennai', 'country' => 'India'],
            ['city' => 'Kolkata', 'country' => 'India'],
            ['city' => 'Bangkok', 'country' => 'Thailand'],
            ['city' => 'Kuala Lumpur', 'country' => 'Malaysia'],
            ['city' => 'Beijing', 'country' => 'China'],
        ], 'routes');

        $this->fill(AirTicketStep::class, [
            ['title' => 'Send Your Request', 'text' => 'Share your route, dates, and number of travelers.'],
            ['title' => 'Receive Options', 'text' => 'We send suitable flight options and clear pricing.'],
            ['title' => 'Confirm & Pay', 'text' => 'Choose your flight and complete the payment.'],
            ['title' => 'Get Your Ticket', 'text' => 'Receive your e-ticket and travel guidance.'],
        ], 'steps');
    }

    private function fill(string $model, array $rows, string $label): void
    {
        if ($model::count() > 0) {
            $this->command->info("Air Ticket {$label} already exist. Skipped.");

            return;
        }
        foreach ($rows as $i => $row) {
            $model::create($row + ['is_active' => true, 'sort_order' => $i + 1]);
        }
        $this->command->info('Air Ticket: '.count($rows)." {$label} added.");
    }
}
