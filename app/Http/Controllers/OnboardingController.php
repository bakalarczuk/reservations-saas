<?php

namespace App\Http\Controllers;

use App\Http\Requests\OnboardingRequest;
use App\Models\Plan;
use App\Services\SubscriptionService;
use Inertia\Inertia;

class OnboardingController extends Controller
{
    public function show()
    {
        if (auth()->user()->restaurant) {
            return redirect()->route('dashboard');
        }

        return Inertia::render('Onboarding/Index');
    }

    public function store(OnboardingRequest $request, SubscriptionService $subscriptionService)
    {
        if (auth()->user()->restaurant) {
            return redirect()->route('dashboard');
        }

        $restaurant = auth()->user()->restaurant()->create($request->validated());

        // Utwórz domyślne godziny otwarcia
        for ($i = 0; $i <= 6; $i++) {
            $restaurant->openingHours()->create([
                'day_of_week' => $i,
                'open_time' => '10:00',
                'close_time' => '22:00',
                'is_closed' => $i === 6,
            ]);
        }

        // Przypisz darmowy plan (z fakturą)
        $freePlan = Plan::where('slug', 'free')->first();
        if ($freePlan) {
            $subscriptionService->subscribe($restaurant, $freePlan);
        }

        return redirect()->route('dashboard')
            ->with('success', 'Restauracja została utworzona! Dodaj teraz stoliki.');
    }
}
