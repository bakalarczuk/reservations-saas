<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        // Dezaktywuj stare plany (grandfathering)
        Plan::whereIn('slug', ['free', 'enterprise'])->update(['is_active' => false]);

        // Free – 0 PLN/mies
        Plan::updateOrCreate(['slug' => 'free'], [
            'name' => 'Free',
            'description' => 'Podstawowy plan darmowy: widget rezerwacji, panel, potwierdzenia email.',
            'price_monthly' => 0,
            'price_yearly' => 0,
            'max_tables' => 2,
            'max_reservations_per_month' => 30,
            'white_label_enabled' => false,
            'guest_crm_enabled' => false,
            'reconfirmation_enabled' => false,
            'google_integration_enabled' => false,
            'max_staff_members' => 1,
            'is_active' => true,
            'sort_order' => 0,
        ]);

        // Starter – 79 PLN/mies
        Plan::updateOrCreate(['slug' => 'starter'], [
            'name' => 'Starter',
            'description' => 'Widget rezerwacji, panel, potwierdzenia email, podstawowa lista gości.',
            'price_monthly' => 7900,
            'price_yearly' => 79000,
            'max_tables' => 5,
            'max_reservations_per_month' => 100,
            'white_label_enabled' => false,
            'guest_crm_enabled' => false,
            'reconfirmation_enabled' => false,
            'google_integration_enabled' => false,
            'max_staff_members' => 1,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        // Pro – 199 PLN/mies
        Plan::updateOrCreate(['slug' => 'pro'], [
            'name' => 'Pro',
            'description' => 'Pełny CRM gości, reconfirmation, Google, white label, nieograniczony zespół.',
            'price_monthly' => 19900,
            'price_yearly' => 199000,
            'max_tables' => null,
            'max_reservations_per_month' => null,
            'white_label_enabled' => true,
            'guest_crm_enabled' => true,
            'reconfirmation_enabled' => true,
            'google_integration_enabled' => true,
            'max_staff_members' => null,
            'is_active' => true,
            'sort_order' => 2,
        ]);
    }
}
