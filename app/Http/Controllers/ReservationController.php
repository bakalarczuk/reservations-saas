<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReservationCreateRequest;
use App\Models\Reservation;
use App\Services\ReservationService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ReservationController extends Controller
{
    use \App\Http\Traits\ResolvesRestaurant;

    public function __construct(
        protected ReservationService $reservationService,
    ) {}

    public function index(Request $request)
    {
        $restaurant = $this->currentRestaurant();

        $query = $restaurant->reservations()->with('table')->orderByDesc('starts_at');

        if ($request->filled('date')) {
            $query->whereDate('starts_at', $request->date);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('guest_name', 'like', "%{$search}%")
                    ->orWhere('guest_email', 'like', "%{$search}%")
                    ->orWhere('guest_phone', 'like', "%{$search}%");
            });
        }

        return Inertia::render('Reservations/Index', [
            'reservations' => $query->paginate(25)->withQueryString(),
            'filters' => $request->only('date', 'status', 'search'),
        ]);
    }

    public function create()
    {
        $restaurant = $this->currentRestaurant();

        return Inertia::render('Reservations/Create', [
            'tables' => $restaurant->tables()->where('is_active', true)->orderBy('sort_order')->get(),
            'maxPartySize' => $restaurant->max_party_size,
        ]);
    }

    public function store(ReservationCreateRequest $request)
    {
        $restaurant = $this->currentRestaurant();

        try {
            $data = $request->validated();
            $data['source'] = $request->input('source', 'admin');
            $reservation = $this->reservationService->create($restaurant, $data);

            if ($request->filled('internal_notes')) {
                $reservation->update(['internal_notes' => $request->internal_notes]);
            }
        } catch (\App\Exceptions\AvailabilityException $e) {
            return back()->withErrors(['time' => $e->getMessage()]);
        }

        return redirect()->route('reservations.index')
            ->with('success', 'Rezerwacja została utworzona.');
    }

    public function show(Reservation $reservation)
    {
        $this->authorize('view', $reservation);

        $reservation->load('table', 'restaurant');

        return Inertia::render('Reservations/Show', [
            'reservation' => $reservation,
        ]);
    }

    public function edit(Reservation $reservation)
    {
        $this->authorize('update', $reservation);

        $restaurant = $this->currentRestaurant();

        return Inertia::render('Reservations/Edit', [
            'reservation' => $reservation->load('table'),
            'tables' => $restaurant->tables()->where('is_active', true)->orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request, Reservation $reservation)
    {
        $this->authorize('update', $reservation);

        $validated = $request->validate([
            'table_id' => 'nullable|exists:tables,id',
            'internal_notes' => 'nullable|string|max:500',
        ]);

        $reservation->update($validated);

        return redirect()->route('reservations.index')
            ->with('success', 'Rezerwacja została zaktualizowana.');
    }

    public function destroy(Reservation $reservation)
    {
        $this->authorize('delete', $reservation);

        $reservation->delete();

        return redirect()->route('reservations.index')
            ->with('success', 'Rezerwacja została usunięta.');
    }

    public function updateStatus(Request $request, Reservation $reservation)
    {
        $this->authorize('update', $reservation);

        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,seated,completed,cancelled,no_show',
        ]);

        $this->reservationService->updateStatus($reservation, $validated['status']);

        return back()->with('success', 'Status rezerwacji został zmieniony.');
    }
}
