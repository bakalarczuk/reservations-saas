<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Super admin – nie potrzebuje permissions (bypass w policies)
        $superAdmin = Role::findOrCreate('super_admin');
        $superAdmin->update(['is_system' => true]);

        // Restaurant owner – pełny dostęp do swojej restauracji
        $owner = Role::findOrCreate('restaurant_owner');
        $owner->update(['is_system' => true]);
        $owner->syncPermissions(Permission::all());

        // Restaurant staff – domyślnie ograniczony
        $staff = Role::findOrCreate('restaurant_staff');
        $staff->update(['is_system' => true]);
        $staff->syncPermissions([
            'reservations.view',
            'reservations.create',
            'reservations.update',
            'reservations.change_status',
            'tables.view',
            'opening_hours.view',
            'blocked_periods.view',
        ]);
    }
}
