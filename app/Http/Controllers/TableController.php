<?php

namespace App\Http\Controllers;

use App\Http\Requests\TableRequest;
use App\Models\Table;
use App\Services\PlanLimitsService;
use Inertia\Inertia;

class TableController extends Controller
{
    use \App\Http\Traits\ResolvesRestaurant;
    public function index(PlanLimitsService $limitsService)
    {
        $restaurant = $this->currentRestaurant();

        return Inertia::render('Tables/Index', [
            'tables' => $restaurant->tables()->orderBy('sort_order')->get(),
            'canAddTable' => $limitsService->canAddTable($restaurant),
            'limits' => $limitsService->getLimitsInfo($restaurant),
        ]);
    }

    public function create(PlanLimitsService $limitsService)
    {
        $restaurant = $this->currentRestaurant();

        if (!$limitsService->canAddTable($restaurant)) {
            return redirect()->route('tables.index')
                ->with('success', 'Osiągnięto limit stolików w Twoim planie. Zmień plan, aby dodać więcej.');
        }

        return Inertia::render('Tables/Create');
    }

    public function store(TableRequest $request, PlanLimitsService $limitsService)
    {
        $restaurant = $this->currentRestaurant();

        if (!$limitsService->canAddTable($restaurant)) {
            return back()->withErrors(['name' => 'Osiągnięto limit stolików w Twoim planie. Zmień plan, aby dodać więcej.']);
        }

        $restaurant->tables()->create($request->validated());

        return redirect()->route('tables.index')
            ->with('success', 'Stolik został dodany.');
    }

    public function edit(Table $table)
    {
        $this->authorize('update', $table);

        return Inertia::render('Tables/Edit', [
            'table' => $table,
        ]);
    }

    public function update(TableRequest $request, Table $table)
    {
        $this->authorize('update', $table);

        $table->update($request->validated());

        return redirect()->route('tables.index')
            ->with('success', 'Stolik został zaktualizowany.');
    }

    public function destroy(Table $table)
    {
        $this->authorize('delete', $table);

        $table->delete();

        return redirect()->route('tables.index')
            ->with('success', 'Stolik został usunięty.');
    }
}
