<?php

namespace App\Http\Controllers;

use App\Http\Requests\RestaurantUpdateRequest;
use App\Http\Traits\ResolvesRestaurant;
use App\Models\Plan;
use App\Services\PlanLimitsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class RestaurantController extends Controller
{
    use ResolvesRestaurant;

    public function edit(PlanLimitsService $limitsService)
    {
        $restaurant = $this->currentRestaurant();

        $whiteLabelPlan = Plan::where('white_label_enabled', true)
            ->where('is_active', true)
            ->orderBy('price_monthly')
            ->first();

        return Inertia::render('Settings/Index', [
            'restaurant' => $restaurant,
            'canWhiteLabel' => $limitsService->canUseWhiteLabel($restaurant),
            'whiteLabelPlanName' => $whiteLabelPlan?->name,
        ]);
    }

    public function update(RestaurantUpdateRequest $request, PlanLimitsService $limitsService)
    {
        $restaurant = $this->currentRestaurant();
        $data = $request->validated();

        // Wymuś domyślne wartości gdy plan nie pozwala na white label
        if (!$limitsService->canUseWhiteLabel($restaurant)) {
            $data['hide_platform_branding'] = false;
            $data['custom_branding_text'] = null;
        }

        $restaurant->update($data);

        return redirect()->route('settings')
            ->with('success', 'Ustawienia zostały zaktualizowane.');
    }

    public function uploadLogo(Request $request)
    {
        $request->validate([
            'logo' => 'required|image|max:2048',
        ]);

        $restaurant = $this->currentRestaurant();

        if ($restaurant->logo) {
            Storage::disk('public')->delete($restaurant->logo);
        }

        $path = $request->file('logo')->store('logos', 'public');
        $restaurant->update(['logo' => $path]);

        return back()->with('success', 'Logo zostało zaktualizowane.');
    }
}
