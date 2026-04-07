<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Restaurant;

class ImpersonateController extends Controller
{
    public function start(Restaurant $restaurant)
    {
        session(['impersonated_restaurant_id' => $restaurant->id]);

        return redirect()->route('dashboard');
    }

    public function stop()
    {
        session()->forget('impersonated_restaurant_id');

        return redirect()->route('admin.dashboard');
    }
}
