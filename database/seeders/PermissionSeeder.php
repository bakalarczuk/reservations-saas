<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            // Rezerwacje
            'reservations.view',
            'reservations.create',
            'reservations.update',
            'reservations.delete',
            'reservations.change_status',

            // Stoliki
            'tables.view',
            'tables.create',
            'tables.update',
            'tables.delete',

            // Godziny otwarcia
            'opening_hours.view',
            'opening_hours.update',

            // Blokady
            'blocked_periods.view',
            'blocked_periods.create',
            'blocked_periods.update',
            'blocked_periods.delete',

            // Ustawienia restauracji
            'settings.view',
            'settings.update',

            // Subskrypcja
            'subscription.view',
            'subscription.manage',

            // Goście
            'guests.view',
            'guests.manage',

            // Widget
            'widget.view',

            // Staff
            'staff.view',
            'staff.manage',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission);
        }
    }
}
