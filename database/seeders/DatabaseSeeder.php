<?php

namespace Database\Seeders;

use App\Models\Plan;
use App\Models\Reservation;
use App\Models\Restaurant;
use App\Models\Table;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(PermissionSeeder::class);
        $this->call(RoleSeeder::class);
        $this->call(PlanSeeder::class);

        // Użytkownik testowy (restaurant owner)
        $user = User::factory()->create([
            'name' => 'Jan Kowalski',
            'email' => 'test@example.com',
        ]);
        $user->assignRole('restaurant_owner');

        // Super admin
        $admin = User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
        ]);
        $admin->assignRole('super_admin');

        // Restauracja testowa
        $restaurant = Restaurant::factory()->create([
            'user_id' => $user->id,
            'name' => 'Bella Italia',
            'slug' => 'bella-italia',
            'description' => 'Autentyczna kuchnia włoska w sercu miasta.',
            'address' => 'ul. Marszałkowska 10',
            'city' => 'Warszawa',
            'phone' => '+48 22 123 45 67',
            'email' => 'kontakt@bellaitalia.pl',
        ]);

        // Subskrypcja Free
        $freePlan = Plan::where('slug', 'free')->first();
        $restaurant->subscription()->create([
            'plan_id' => $freePlan->id,
            'status' => 'active',
            'billing_cycle' => 'monthly',
            'starts_at' => now(),
            'ends_at' => now()->addMonth(),
        ]);

        // Godziny otwarcia
        $hours = [
            ['day_of_week' => 0, 'open_time' => '11:00', 'close_time' => '22:00', 'is_closed' => false],
            ['day_of_week' => 1, 'open_time' => '11:00', 'close_time' => '22:00', 'is_closed' => false],
            ['day_of_week' => 2, 'open_time' => '11:00', 'close_time' => '22:00', 'is_closed' => false],
            ['day_of_week' => 3, 'open_time' => '11:00', 'close_time' => '22:00', 'is_closed' => false],
            ['day_of_week' => 4, 'open_time' => '11:00', 'close_time' => '23:00', 'is_closed' => false],
            ['day_of_week' => 5, 'open_time' => '12:00', 'close_time' => '23:00', 'is_closed' => false],
            ['day_of_week' => 6, 'open_time' => '12:00', 'close_time' => '21:00', 'is_closed' => false],
        ];

        foreach ($hours as $hour) {
            $restaurant->openingHours()->create($hour);
        }

        // Stoliki
        $tables = [
            ['name' => 'Stolik 1', 'capacity' => 2, 'sort_order' => 1],
            ['name' => 'Stolik 2', 'capacity' => 2, 'sort_order' => 2],
            ['name' => 'Stolik 3', 'capacity' => 4, 'sort_order' => 3],
            ['name' => 'Stolik 4', 'capacity' => 4, 'sort_order' => 4],
            ['name' => 'Stolik 5', 'capacity' => 6, 'sort_order' => 5],
            ['name' => 'Przy oknie', 'capacity' => 4, 'sort_order' => 6],
            ['name' => 'Taras 1', 'capacity' => 4, 'sort_order' => 7],
            ['name' => 'Taras 2', 'capacity' => 6, 'sort_order' => 8],
            ['name' => 'Sala prywatna', 'capacity' => 12, 'sort_order' => 9],
        ];

        $createdTables = [];
        foreach ($tables as $table) {
            $createdTables[] = $restaurant->tables()->create(array_merge($table, ['is_active' => true]));
        }

        // Przykładowe rezerwacje na dziś i jutro
        $today = Carbon::today();

        $reservationsData = [
            ['guest_name' => 'Anna Nowak', 'guest_email' => 'anna@example.com', 'guest_phone' => '+48501234567', 'party_size' => 2, 'hour' => '12:00', 'day' => 0, 'table' => 0],
            ['guest_name' => 'Piotr Wiśniewski', 'guest_email' => 'piotr@example.com', 'guest_phone' => '+48502345678', 'party_size' => 4, 'hour' => '13:00', 'day' => 0, 'table' => 2],
            ['guest_name' => 'Maria Kowalczyk', 'guest_email' => 'maria@example.com', 'guest_phone' => '+48503456789', 'party_size' => 3, 'hour' => '18:00', 'day' => 0, 'table' => 3],
            ['guest_name' => 'Tomasz Zieliński', 'guest_email' => 'tomasz@example.com', 'guest_phone' => '+48504567890', 'party_size' => 6, 'hour' => '19:00', 'day' => 0, 'table' => 4],
            ['guest_name' => 'Katarzyna Lewandowska', 'guest_email' => 'katarzyna@example.com', 'guest_phone' => '+48505678901', 'party_size' => 2, 'hour' => '12:00', 'day' => 1, 'table' => 1],
            ['guest_name' => 'Michał Szymański', 'guest_email' => 'michal@example.com', 'guest_phone' => '+48506789012', 'party_size' => 8, 'hour' => '19:00', 'day' => 1, 'table' => 8],
        ];

        foreach ($reservationsData as $data) {
            $startsAt = $today->copy()->addDays($data['day'])->setTimeFromTimeString($data['hour']);

            $restaurant->reservations()->create([
                'table_id' => $createdTables[$data['table']]->id,
                'guest_name' => $data['guest_name'],
                'guest_email' => $data['guest_email'],
                'guest_phone' => $data['guest_phone'],
                'party_size' => $data['party_size'],
                'starts_at' => $startsAt,
                'ends_at' => $startsAt->copy()->addMinutes(90),
                'status' => 'confirmed',
                'cancellation_token' => Str::uuid(),
            ]);
        }
    }
}
