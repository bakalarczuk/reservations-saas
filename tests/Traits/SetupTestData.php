<?php

namespace Tests\Traits;

use App\Models\Plan;
use App\Models\Restaurant;
use App\Models\Subscription;
use App\Models\Table;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\RoleSeeder;

trait SetupTestData
{
    protected User $owner;
    protected User $admin;
    protected Restaurant $restaurant;
    protected Plan $starterPlan;
    protected Plan $proPlan;

    protected function setupTestData(): void
    {
        $this->seed(PermissionSeeder::class);
        $this->seed(RoleSeeder::class);

        $this->starterPlan = Plan::factory()->create([
            'slug' => 'starter',
            'name' => 'Starter',
            'price_monthly' => 7900,
            'max_tables' => 5,
            'max_reservations_per_month' => 100,
            'white_label_enabled' => false,
            'guest_crm_enabled' => false,
            'reconfirmation_enabled' => false,
        ]);

        $this->proPlan = Plan::factory()->create([
            'slug' => 'pro',
            'name' => 'Pro',
            'price_monthly' => 19900,
            'max_tables' => null,
            'max_reservations_per_month' => null,
            'white_label_enabled' => true,
            'guest_crm_enabled' => true,
            'reconfirmation_enabled' => true,
            'google_integration_enabled' => true,
        ]);

        $this->owner = User::factory()->create();
        $this->owner->assignRole('restaurant_owner');

        $this->restaurant = Restaurant::factory()->create([
            'user_id' => $this->owner->id,
            'slug' => 'test-restaurant',
            'timezone' => 'Europe/Warsaw',
        ]);

        Subscription::factory()->create([
            'restaurant_id' => $this->restaurant->id,
            'plan_id' => $this->starterPlan->id,
        ]);

        // Default opening hours
        for ($i = 0; $i <= 6; $i++) {
            $this->restaurant->openingHours()->create([
                'day_of_week' => $i,
                'open_time' => '10:00',
                'close_time' => '22:00',
                'is_closed' => false,
            ]);
        }

        // Default tables
        for ($i = 1; $i <= 3; $i++) {
            Table::factory()->create([
                'restaurant_id' => $this->restaurant->id,
                'name' => "Stolik $i",
                'capacity' => 4,
                'sort_order' => $i,
            ]);
        }

        $this->admin = User::factory()->create();
        $this->admin->assignRole('super_admin');
    }
}
