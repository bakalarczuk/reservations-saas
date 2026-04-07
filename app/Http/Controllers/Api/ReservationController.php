<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReservationCreateRequest;
use App\Http\Resources\ReservationResource;
use App\Models\Reservation;
use App\Services\ReservationService;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function __construct(
        protected ReservationService $reservationService,
    ) {}

    public function index(Request $request)
    {
        $restaurant = $request->user()->restaurant;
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

        $perPage = min($request->integer('per_page', 25), 100);

        return ReservationResource::collection($query->paginate($perPage));
    }

    public function store(ReservationCreateRequest $request)
    {
        $restaurant = $request->user()->restaurant;

        try {
            $reservation = $this->reservationService->create($restaurant, $request->validated());

            if ($request->filled('internal_notes')) {
                $reservation->update(['internal_notes' => $request->internal_notes]);
            }
        } catch (\App\Exceptions\AvailabilityException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return new ReservationResource($reservation->load('table'));
    }

    public function show(Reservation $reservation)
    {
        $this->authorize('view', $reservation);

        return new ReservationResource($reservation->load('table'));
    }

    public function update(Request $request, Reservation $reservation)
    {
        $this->authorize('update', $reservation);

        $validated = $request->validate([
            'table_id' => 'nullable|exists:tables,id',
            'internal_notes' => 'nullable|string|max:500',
        ]);

        $reservation->update($validated);

        return new ReservationResource($reservation->load('table'));
    }

    public function destroy(Reservation $reservation)
    {
        $this->authorize('delete', $reservation);

        $reservation->delete();

        return response()->noContent();
    }

    public function updateStatus(Request $request, Reservation $reservation)
    {
        $this->authorize('update', $reservation);

        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled,no_show',
        ]);

        $this->reservationService->updateStatus($reservation, $validated['status']);

        return new ReservationResource($reservation->fresh()->load('table'));
    }
}
