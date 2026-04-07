<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Reservation;
use App\Models\Restaurant;
use App\Models\Subscription;
use App\Models\User;
use Carbon\Carbon;

class AdminStatsService
{
    public function getPlatformStats(): array
    {
        return [
            'total_restaurants' => Restaurant::count(),
            'total_users' => User::count(),
            'total_reservations' => Reservation::count(),
            'active_subscriptions' => Subscription::where('status', 'active')->count(),
            'reservations_today' => Reservation::whereDate('starts_at', Carbon::today())->count(),
            'new_restaurants_this_month' => Restaurant::where('created_at', '>=', Carbon::now()->startOfMonth())->count(),
        ];
    }

    public function getRevenueStats(): array
    {
        $paidInvoices = Invoice::where('status', 'paid');

        return [
            'total_revenue' => $paidInvoices->sum('amount'),
            'revenue_this_month' => (clone $paidInvoices)->where('paid_at', '>=', Carbon::now()->startOfMonth())->sum('amount'),
            'mrr' => Subscription::where('status', 'active')
                ->join('plans', 'subscriptions.plan_id', '=', 'plans.id')
                ->sum('plans.price_monthly'),
            'pending_invoices' => Invoice::whereIn('status', ['sent', 'overdue'])->sum('amount'),
        ];
    }
}
