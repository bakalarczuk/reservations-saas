<?php

namespace App\Policies;

use App\Models\BlockedPeriod;
use App\Models\User;

class BlockedPeriodPolicy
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

    public function create(User $user): bool
    {
        return $user->currentRestaurant() !== null;
    }

    public function update(User $user, BlockedPeriod $blockedPeriod): bool
    {
        return $user->currentRestaurant()?->id === $blockedPeriod->restaurant_id;
    }

    public function delete(User $user, BlockedPeriod $blockedPeriod): bool
    {
        return $user->currentRestaurant()?->id === $blockedPeriod->restaurant_id;
    }
}
