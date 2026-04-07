<?php

namespace App\Http\Controllers;

use App\Http\Traits\ResolvesRestaurant;
use Inertia\Inertia;

class WidgetController extends Controller
{
    use ResolvesRestaurant;

    public function index()
    {
        $restaurant = $this->currentRestaurant();

        return Inertia::render('Widget/Index', [
            'restaurant' => $restaurant->only('name', 'slug'),
            'bookingUrl' => route('booking.show', $restaurant->slug),
        ]);
    }
}
