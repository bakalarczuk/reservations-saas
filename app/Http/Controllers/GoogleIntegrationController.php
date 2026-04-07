<?php

namespace App\Http\Controllers;

use App\Http\Traits\ResolvesRestaurant;
use Inertia\Inertia;

class GoogleIntegrationController extends Controller
{
    use ResolvesRestaurant;

    public function index()
    {
        $restaurant = $this->currentRestaurant();

        return Inertia::render('GoogleIntegration/Index', [
            'restaurant' => $restaurant->only('name', 'slug', 'google_place_id'),
            'bookingUrl' => route('booking.show', $restaurant->slug),
            'googleBookingUrl' => route('booking.show', $restaurant->slug) . '?utm_source=google',
        ]);
    }
}
