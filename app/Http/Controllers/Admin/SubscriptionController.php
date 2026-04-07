<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Models\Subscription;
use App\Services\SubscriptionService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class SubscriptionController extends Controller
{
    public function index(Request $request)
    {
        $query = Subscription::with('restaurant', 'plan')->orderByDesc('created_at');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        return Inertia::render('Admin/Subscriptions/Index', [
            'subscriptions' => $query->paginate(25)->withQueryString(),
            'filters' => $request->only('status'),
        ]);
    }

    public function show(Subscription $subscription)
    {
        $subscription->load('restaurant', 'plan', 'invoices');

        return Inertia::render('Admin/Subscriptions/Show', [
            'subscription' => $subscription,
            'plans' => Plan::where('is_active', true)->orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request, Subscription $subscription, SubscriptionService $service)
    {
        $validated = $request->validate([
            'plan_id' => 'required|exists:plans,id',
        ]);

        $plan = Plan::findOrFail($validated['plan_id']);
        $service->changePlan($subscription, $plan);

        return back()->with('success', 'Plan zmieniony.');
    }
}
