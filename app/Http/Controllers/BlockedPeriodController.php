<?php

namespace App\Http\Controllers;

use App\Http\Requests\BlockedPeriodRequest;
use App\Models\BlockedPeriod;
use Inertia\Inertia;

class BlockedPeriodController extends Controller
{
    use \App\Http\Traits\ResolvesRestaurant;
    public function index()
    {
        $restaurant = $this->currentRestaurant();

        return Inertia::render('BlockedPeriods/Index', [
            'blockedPeriods' => $restaurant->blockedPeriods()
                ->orderByDesc('starts_at')
                ->get(),
        ]);
    }

    public function create()
    {
        return Inertia::render('BlockedPeriods/Create');
    }

    public function store(BlockedPeriodRequest $request)
    {
        $restaurant = $this->currentRestaurant();

        $restaurant->blockedPeriods()->create($request->validated());

        return redirect()->route('blocked-periods.index')
            ->with('success', 'Okres został zablokowany.');
    }

    public function edit(BlockedPeriod $blockedPeriod)
    {
        $this->authorize('update', $blockedPeriod);

        return Inertia::render('BlockedPeriods/Edit', [
            'blockedPeriod' => $blockedPeriod,
        ]);
    }

    public function update(BlockedPeriodRequest $request, BlockedPeriod $blockedPeriod)
    {
        $this->authorize('update', $blockedPeriod);

        $blockedPeriod->update($request->validated());

        return redirect()->route('blocked-periods.index')
            ->with('success', 'Zablokowany okres został zaktualizowany.');
    }

    public function destroy(BlockedPeriod $blockedPeriod)
    {
        $this->authorize('delete', $blockedPeriod);

        $blockedPeriod->delete();

        return redirect()->route('blocked-periods.index')
            ->with('success', 'Zablokowany okres został usunięty.');
    }
}
