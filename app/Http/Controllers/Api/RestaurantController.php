<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\RestaurantUpdateRequest;
use App\Http\Resources\RestaurantResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RestaurantController extends Controller
{
    public function show(Request $request)
    {
        return new RestaurantResource($request->user()->restaurant);
    }

    public function update(RestaurantUpdateRequest $request)
    {
        $restaurant = $request->user()->restaurant;
        $restaurant->update($request->validated());

        return new RestaurantResource($restaurant);
    }

    public function uploadLogo(Request $request)
    {
        $request->validate([
            'logo' => 'required|image|max:2048',
        ]);

        $restaurant = $request->user()->restaurant;

        if ($restaurant->logo) {
            Storage::disk('public')->delete($restaurant->logo);
        }

        $path = $request->file('logo')->store('logos', 'public');
        $restaurant->update(['logo' => $path]);

        return new RestaurantResource($restaurant);
    }
}
