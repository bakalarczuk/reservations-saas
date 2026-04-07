<?php

namespace App\Policies;

use App\Models\Table;
use App\Models\User;

class TablePolicy
{
    public function before(User $user, string $ability): ?bool
    {
        if ($user->hasRole('super_admin')) {
            return true;
        }
        return null;
    }

    public function viewAny(User $user): bool
    {
        return $user->currentRestaurant() !== null;
    }

    public function view(User $user, Table $table): bool
    {
        return $user->currentRestaurant()?->id === $table->restaurant_id;
    }

    public function create(User $user): bool
    {
        return $user->currentRestaurant() !== null;
    }

    public function update(User $user, Table $table): bool
    {
        return $user->currentRestaurant()?->id === $table->restaurant_id;
    }

    public function delete(User $user, Table $table): bool
    {
        return $user->currentRestaurant()?->id === $table->restaurant_id;
    }
}
