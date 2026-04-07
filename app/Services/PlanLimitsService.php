<?php

namespace App\Services;

use App\Models\Restaurant;
use Carbon\Carbon;

class PlanLimitsService
{
    public function canAddTable(Restaurant $restaurant): bool
    {
        $plan = $restaurant->currentPlan();

        if (!$plan || $plan->max_tables === null) {
            return true;
        }

        return $restaurant->tables()->where('is_active', true)->count() < $plan->max_tables;
    }

    public function canAcceptReservation(Restaurant $restaurant): bool
    {
        $plan = $restaurant->currentPlan();

        if (!$plan || $plan->max_reservations_per_month === null) {
            return true;
        }

        return $restaurant->reservations()
            ->where('status', '!=', 'cancelled')
            ->where('created_at', '>=', Carbon::now()->startOfMonth())
            ->count() < $plan->max_reservations_per_month;
    }

    public function canUseWhiteLabel(Restaurant $restaurant): bool
    {
        return $restaurant->currentPlan()?->white_label_enabled ?? false;
    }

    public function canUseGuestCrm(Restaurant $restaurant): bool
    {
        return $restaurant->currentPlan()?->guest_crm_enabled ?? false;
    }

    public function canUseReconfirmation(Restaurant $restaurant): bool
    {
        return $restaurant->currentPlan()?->reconfirmation_enabled ?? false;
    }

    public function canUseGoogleIntegration(Restaurant $restaurant): bool
    {
        return $restaurant->currentPlan()?->google_integration_enabled ?? false;
    }

    public function canAddStaff(Restaurant $restaurant): bool
    {
        $plan = $restaurant->currentPlan();

        if (!$plan || $plan->max_staff_members === null) {
            return true;
        }

        return $restaurant->staff()->count() < $plan->max_staff_members;
    }

    public function getLimitsInfo(Restaurant $restaurant): array
    {
        $plan = $restaurant->currentPlan();

        return [
            'tables_used' => $restaurant->tables()->where('is_active', true)->count(),
            'tables_limit' => $plan?->max_tables,
            'reservations_used' => $restaurant->reservations()
                ->where('status', '!=', 'cancelled')
                ->where('created_at', '>=', Carbon::now()->startOfMonth())
                ->count(),
            'reservations_limit' => $plan?->max_reservations_per_month,
            'staff_used' => $restaurant->staff()->count(),
            'staff_limit' => $plan?->max_staff_members,
            'white_label' => $plan?->white_label_enabled ?? false,
            'guest_crm' => $plan?->guest_crm_enabled ?? false,
            'reconfirmation' => $plan?->reconfirmation_enabled ?? false,
            'google_integration' => $plan?->google_integration_enabled ?? false,
            'plan_name' => $plan?->name ?? 'Brak planu',
        ];
    }
}
