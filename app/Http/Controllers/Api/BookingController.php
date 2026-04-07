<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\BookingRequest;
use App\Http\Resources\ReservationResource;
use App\Http\Resources\RestaurantResource;
use App\Models\Restaurant;
use App\Services\AvailabilityService;
use App\Services\ReservationService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function __construct(
        protected AvailabilityService $availabilityService,
        protected ReservationService $reservationService,
    ) {}

    public function show(Restaurant $restaurant)
    {
        if (!$restaurant->is_active) {
            return response()->json(['message' => 'Rezerwacje tymczasowo niedostępne.'], 403);
        }

        return new RestaurantResource($restaurant);
    }

    public function slots(Restaurant $restaurant, Request $request)
    {
        $request->validate([
            'date' => 'required|date|after_or_equal:today',
            'party_size' => 'required|integer|min:1|max:' . $restaurant->max_party_size,
        ]);

        $date = Carbon::parse($request->date);
        $slots = $this->availabilityService->getAvailableSlots($restaurant, $date, $request->party_size);

        return response()->json(['slots' => $slots]);
    }

    public function store(BookingRequest $request, Restaurant $restaurant)
    {
        if (!$restaurant->is_active) {
            return response()->json(['message' => 'Rezerwacje tymczasowo niedostępne.'], 403);
        }

        try {
            $reservation = $this->reservationService->create($restaurant, $request->validated());
        } catch (\App\Exceptions\AvailabilityException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return new ReservationResource($reservation->load('table'));
    }

    public function cancel(Restaurant $restaurant, string $token)
    {
        try {
            $reservation = $this->reservationService->cancelByToken($token);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException) {
            return response()->json(['message' => 'Nieprawidłowy token anulowania.'], 404);
        }

        return response()->json(['message' => 'Rezerwacja została anulowana.']);
    }
}
