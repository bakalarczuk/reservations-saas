<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PlanFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->word(),
            'slug' => fake()->unique()->slug(1),
            'price_monthly' => 9900,
            'price_yearly' => 99000,
            'max_tables' => 5,
            'max_reservations_per_month' => 100,
            'white_label_enabled' => false,
            'guest_crm_enabled' => false,
            'reconfirmation_enabled' => false,
            'google_integration_enabled' => false,
            'is_active' => true,
            'sort_order' => 1,
        ];
    }
}
