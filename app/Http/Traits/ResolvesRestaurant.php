<?php

namespace App\Http\Traits;

use App\Models\Restaurant;

trait ResolvesRestaurant
{
    protected function currentRestaurant(): ?Restaurant
    {
        $user = auth()->user();

        // Super admin impersonacja
        $impersonatedId = session('impersonated_restaurant_id');
        if ($impersonatedId && $user->hasRole('super_admin')) {
            return Restaurant::find($impersonatedId);
        }

        // Owner lub staff
        return $user->currentRestaurant();
    }
}
