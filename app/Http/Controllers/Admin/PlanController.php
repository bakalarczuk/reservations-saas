<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PlanController extends Controller
{
    public function index()
    {
        return Inertia::render('Admin/Plans/Index', [
            'plans' => Plan::withCount('subscriptions')->orderBy('sort_order')->get(),
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Plans/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:plans,slug|alpha_dash',
            'description' => 'nullable|string|max:1000',
            'price_monthly' => 'required|integer|min:0',
            'price_yearly' => 'nullable|integer|min:0',
            'max_tables' => 'nullable|integer|min:1',
            'max_reservations_per_month' => 'nullable|integer|min:1',
            'white_label_enabled' => 'boolean',
            'guest_crm_enabled' => 'boolean',
            'reconfirmation_enabled' => 'boolean',
            'google_integration_enabled' => 'boolean',
            'max_staff_members' => 'nullable|integer|min:1',
            'is_active' => 'boolean',
            'sort_order' => 'integer|min:0',
        ]);

        Plan::create($validated);

        return redirect()->route('admin.plans.index')->with('success', 'Plan utworzony.');
    }

    public function edit(Plan $plan)
    {
        return Inertia::render('Admin/Plans/Edit', [
            'plan' => $plan,
        ]);
    }

    public function update(Request $request, Plan $plan)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'price_monthly' => 'required|integer|min:0',
            'price_yearly' => 'nullable|integer|min:0',
            'max_tables' => 'nullable|integer|min:1',
            'max_reservations_per_month' => 'nullable|integer|min:1',
            'white_label_enabled' => 'boolean',
            'guest_crm_enabled' => 'boolean',
            'reconfirmation_enabled' => 'boolean',
            'google_integration_enabled' => 'boolean',
            'max_staff_members' => 'nullable|integer|min:1',
            'is_active' => 'boolean',
        ]);

        $plan->update($validated);

        return redirect()->route('admin.plans.index')->with('success', 'Plan zaktualizowany.');
    }

    public function destroy(Plan $plan)
    {
        if ($plan->subscriptions()->exists()) {
            return back()->withErrors(['plan' => 'Nie można usunąć planu z aktywnymi subskrypcjami.']);
        }

        $plan->delete();

        return redirect()->route('admin.plans.index')->with('success', 'Plan usunięty.');
    }
}
