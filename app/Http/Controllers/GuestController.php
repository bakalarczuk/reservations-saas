<?php

namespace App\Http\Controllers;

use App\Http\Traits\ResolvesRestaurant;
use App\Models\Guest;
use App\Services\PlanLimitsService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class GuestController extends Controller
{
    use ResolvesRestaurant;

    public function index(Request $request, PlanLimitsService $limitsService)
    {
        $restaurant = $this->currentRestaurant();
        $query = $restaurant->guests()->orderByDesc('last_visit_at');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('tag')) {
            $tag = $request->tag;
            $query->whereJsonContains('tags', $tag);
        }

        return Inertia::render('Guests/Index', [
            'guests' => $query->paginate(25)->withQueryString(),
            'filters' => $request->only('search', 'tag'),
            'canManage' => $limitsService->canUseGuestCrm($restaurant),
        ]);
    }

    public function show(Guest $guest, PlanLimitsService $limitsService)
    {
        $restaurant = $this->currentRestaurant();

        if ($guest->restaurant_id !== $restaurant->id) {
            abort(403);
        }

        $guest->load('reservations.table');

        return Inertia::render('Guests/Show', [
            'guest' => $guest,
            'reservations' => $guest->reservations()->orderByDesc('starts_at')->limit(50)->with('table')->get(),
            'canManage' => $limitsService->canUseGuestCrm($restaurant),
        ]);
    }

    public function update(Request $request, Guest $guest, PlanLimitsService $limitsService)
    {
        $restaurant = $this->currentRestaurant();

        if ($guest->restaurant_id !== $restaurant->id) {
            abort(403);
        }

        if (!$limitsService->canUseGuestCrm($restaurant)) {
            return back()->withErrors(['plan' => 'Zarządzanie gośćmi dostępne w planie Pro.']);
        }

        $validated = $request->validate([
            'tags' => 'array',
            'tags.*' => 'string|in:vip,blacklist,regular',
            'notes' => 'nullable|string|max:1000',
        ]);

        $guest->update($validated);

        return back()->with('success', 'Profil gościa zaktualizowany.');
    }
}
