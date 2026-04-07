<?php

namespace App\Http\Controllers;

use App\Exceptions\AvailabilityException;
use App\Http\Requests\BookingRequest;
use App\Models\Restaurant;
use App\Services\AvailabilityService;
use App\Services\ReservationService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Inertia\Inertia;

class BookingController extends Controller
{
    public function __construct(
        protected AvailabilityService $availabilityService,
        protected ReservationService $reservationService,
    ) {}

    public function show(Restaurant $restaurant, Request $request)
    {
        if (!$restaurant->is_active) {
            return Inertia::render('Booking/Unavailable', [
                'restaurant' => $restaurant->only('name', 'slug'),
            ]);
        }

        return Inertia::render('Booking/Show', [
            'restaurant' => $restaurant->only(
                'name', 'slug', 'description', 'address', 'city', 'phone', 'email', 'logo', 'max_party_size',
                'primary_color', 'accent_color', 'text_color', 'widget_heading', 'hide_platform_branding', 'custom_branding_text',
            ),
            'source' => match($request->query('utm_source')) {
                'google' => 'google',
                'facebook' => 'facebook',
                'instagram' => 'facebook',
                default => 'widget',
            },
        ]);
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
            abort(403, 'Rezerwacje tymczasowo niedostępne.');
        }

        try {
            $data = $request->validated();
            $data['source'] = $request->input('source', 'widget');
            $reservation = $this->reservationService->create($restaurant, $data);
        } catch (AvailabilityException $e) {
            return back()->withErrors(['time' => $e->getMessage()]);
        }

        return redirect()->route('booking.confirmed', $restaurant->slug)
            ->with('reservation_id', $reservation->id);
    }

    public function confirmed(Restaurant $restaurant)
    {
        return Inertia::render('Booking/Confirmed', [
            'restaurant' => $restaurant->only('name', 'slug', 'address', 'city', 'primary_color', 'hide_platform_branding', 'custom_branding_text'),
        ]);
    }

    public function cancel(Restaurant $restaurant, string $token)
    {
        $reservation = $restaurant->reservations()
            ->where('cancellation_token', $token)
            ->where('status', '!=', 'cancelled')
            ->firstOrFail();

        return Inertia::render('Booking/Cancel', [
            'restaurant' => $restaurant->only('name', 'slug', 'primary_color', 'hide_platform_branding', 'custom_branding_text'),
            'reservation' => $reservation->only('id', 'guest_name', 'starts_at', 'party_size', 'cancellation_token'),
        ]);
    }

    public function confirmCancel(Restaurant $restaurant, string $token)
    {
        $this->reservationService->cancelByToken($token);

        return redirect()->route('booking.show', $restaurant->slug)
            ->with('message', 'Rezerwacja została anulowana.');
    }

    public function reconfirm(Restaurant $restaurant, string $token)
    {
        $reservation = $restaurant->reservations()
            ->where('reconfirmation_token', $token)
            ->whereNull('reconfirmed_at')
            ->whereIn('status', ['pending', 'confirmed'])
            ->firstOrFail();

        $reservation->update([
            'reconfirmed_at' => now(),
            'status' => 'confirmed',
        ]);

        return Inertia::render('Booking/Reconfirmed', [
            'restaurant' => $restaurant->only('name', 'slug', 'primary_color'),
        ]);
    }
}
