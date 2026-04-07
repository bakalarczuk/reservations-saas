<?php

namespace Database\Factories;

use App\Models\Restaurant;
use App\Models\Table;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ReservationFactory extends Factory
{
    public function definition(): array
    {
        $startsAt = fake()->dateTimeBetween('now', '+2 weeks');

        return [
            'restaurant_id' => Restaurant::factory(),
            'table_id' => Table::factory(),
            'guest_name' => fake()->name(),
            'guest_email' => fake()->safeEmail(),
            'guest_phone' => fake()->numerify('+48#########'),
            'party_size' => fake()->numberBetween(1, 8),
            'starts_at' => $startsAt,
            'ends_at' => (clone $startsAt)->modify('+90 minutes'),
            'status' => fake()->randomElement(['pending', 'confirmed']),
            'notes' => fake()->optional()->sentence(),
            'cancellation_token' => Str::uuid(),
        ];
    }
}
