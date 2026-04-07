<?php

namespace App\Policies;

use App\Models\Reservation;
use App\Models\User;

class ReservationPolicy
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

    public function view(User $user, Reservation $reservation): bool
    {
        return $user->currentRestaurant()?->id === $reservation->restaurant_id;
    }

    public function create(User $user): bool
    {
        return $user->currentRestaurant() !== null;
    }

    public function update(User $user, Reservation $reservation): bool
    {
        return $user->currentRestaurant()?->id === $reservation->restaurant_id;
    }

    public function delete(User $user, Reservation $reservation): bool
    {
        return $user->currentRestaurant()?->id === $reservation->restaurant_id;
    }
}
