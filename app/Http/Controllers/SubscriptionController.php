<?php

namespace App\Http\Controllers;

use App\Http\Traits\ResolvesRestaurant;
use App\Services\PlanLimitsService;
use App\Services\SubscriptionService;
use Inertia\Inertia;

class SubscriptionController extends Controller
{
    use ResolvesRestaurant;

    public function index(PlanLimitsService $limitsService)
    {
        $restaurant = $this->currentRestaurant();
        $subscription = $restaurant->subscription?->load('plan');

        return Inertia::render('Subscription/Index', [
            'subscription' => $subscription ? [
                'plan_name' => $subscription->plan->name,
                'plan_price' => $subscription->plan->formattedPrice(),
                'status' => $subscription->status,
                'billing_cycle' => $subscription->billing_cycle,
                'starts_at' => $subscription->starts_at?->format('d.m.Y'),
                'ends_at' => $subscription->ends_at?->format('d.m.Y'),
                'cancelled_at' => $subscription->cancelled_at?->format('d.m.Y'),
            ] : null,
            'limits' => $limitsService->getLimitsInfo($restaurant),
        ]);
    }

    public function cancel(SubscriptionService $subscriptionService)
    {
        $restaurant = $this->currentRestaurant();
        $subscription = $restaurant->subscription;

        if (!$subscription || $subscription->status !== 'active') {
            return back()->withErrors(['subscription' => 'Brak aktywnej subskrypcji.']);
        }

        $subscriptionService->cancel($subscription);

        return back()->with('success', 'Subskrypcja zostanie anulowana na koniec okresu rozliczeniowego (' . $subscription->ends_at->format('d.m.Y') . ').');
    }

    public function reactivate(SubscriptionService $subscriptionService)
    {
        $restaurant = $this->currentRestaurant();
        $subscription = $restaurant->subscription;

        if (!$subscription || $subscription->status !== 'pending_cancellation') {
            return back()->withErrors(['subscription' => 'Brak subskrypcji do przywrócenia.']);
        }

        $subscriptionService->reactivate($subscription);

        return back()->with('success', 'Rezygnacja cofnięta. Subskrypcja będzie kontynuowana.');
    }
}
