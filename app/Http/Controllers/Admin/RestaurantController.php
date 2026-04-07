<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Models\Restaurant;
use App\Models\User;
use App\Services\SubscriptionService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class RestaurantController extends Controller
{
    public function index(Request $request)
    {
        $query = Restaurant::with('user', 'subscription.plan')
            ->withCount('reservations', 'tables');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        return Inertia::render('Admin/Restaurants/Index', [
            'restaurants' => $query->orderByDesc('created_at')->paginate(25)->withQueryString(),
            'filters' => $request->only('search', 'status'),
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Restaurants/Create', [
            'users' => User::doesntHave('restaurant')->orderBy('name')->get(['id', 'name', 'email']),
            'plans' => Plan::where('is_active', true)->orderBy('sort_order')->get(['id', 'name']),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id|unique:restaurants,user_id',
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:restaurants,slug|alpha_dash',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'phone' => ['required', 'string', 'regex:/^[0-9\s\+\-]{9,15}$/'],
            'email' => 'required|email|max:255',
            'plan_id' => 'required|exists:plans,id',
        ]);

        $planId = $validated['plan_id'];
        unset($validated['plan_id']);

        $restaurant = Restaurant::create($validated);

        // Domyślne godziny otwarcia
        for ($i = 0; $i <= 6; $i++) {
            $restaurant->openingHours()->create([
                'day_of_week' => $i,
                'open_time' => '10:00',
                'close_time' => '22:00',
                'is_closed' => $i === 6,
            ]);
        }

        // Subskrypcja
        $restaurant->subscription()->create([
            'plan_id' => $planId,
            'status' => 'active',
            'billing_cycle' => 'monthly',
            'starts_at' => now(),
        ]);

        return redirect()->route('admin.restaurants.index')
            ->with('success', 'Restauracja została utworzona.');
    }

    public function show(Restaurant $restaurant)
    {
        $restaurant->load('user', 'subscription.plan', 'tables', 'openingHours');
        $restaurant->loadCount('reservations');

        return Inertia::render('Admin/Restaurants/Show', [
            'restaurant' => $restaurant,
            'recentReservations' => $restaurant->reservations()
                ->orderByDesc('created_at')
                ->limit(10)
                ->with('table')
                ->get(),
            'plans' => Plan::where('is_active', true)->orderBy('sort_order')->get(['id', 'name', 'price_monthly']),
        ]);
    }

    public function edit(Restaurant $restaurant)
    {
        $restaurant->load('subscription.plan');

        return Inertia::render('Admin/Restaurants/Edit', [
            'restaurant' => $restaurant,
        ]);
    }

    public function update(Request $request, Restaurant $restaurant)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'is_active' => 'boolean',
        ]);

        $restaurant->update($validated);

        return redirect()->route('admin.restaurants.index')
            ->with('success', 'Restauracja zaktualizowana.');
    }

    public function destroy(Restaurant $restaurant)
    {
        $restaurant->delete();

        return redirect()->route('admin.restaurants.index')
            ->with('success', 'Restauracja usunięta.');
    }

    public function toggleActive(Restaurant $restaurant)
    {
        $restaurant->update(['is_active' => !$restaurant->is_active]);

        return back()->with('success', $restaurant->is_active ? 'Restauracja aktywowana.' : 'Restauracja dezaktywowana.');
    }

    public function assignPlan(Request $request, Restaurant $restaurant, SubscriptionService $subscriptionService)
    {
        $validated = $request->validate([
            'plan_id' => 'required|exists:plans,id',
        ]);

        $plan = Plan::findOrFail($validated['plan_id']);
        $subscriptionService->subscribe($restaurant, $plan);
        $restaurant->update(['is_active' => true]);

        return back()->with('success', 'Plan ' . $plan->name . ' przypisany do restauracji.');
    }

    public function removePlan(Restaurant $restaurant)
    {
        if ($restaurant->subscription) {
            $restaurant->subscription->update([
                'status' => 'cancelled',
                'cancelled_at' => now(),
                'ends_at' => now(),
            ]);
        }

        $restaurant->update(['is_active' => false]);

        return back()->with('success', 'Plan usunięty. Restauracja dezaktywowana.');
    }

    public function cancelPlan(Restaurant $restaurant, SubscriptionService $subscriptionService)
    {
        $subscription = $restaurant->subscription;

        if (!$subscription || $subscription->status !== 'active') {
            return back()->withErrors(['subscription' => 'Brak aktywnej subskrypcji.']);
        }

        $subscriptionService->cancel($subscription);

        return back()->with('success', 'Subskrypcja anulowana. Usługa aktywna do ' . $subscription->ends_at->format('d.m.Y') . '.');
    }
}
