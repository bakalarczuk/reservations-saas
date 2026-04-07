<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Plan;
use App\Models\Restaurant;
use App\Models\Subscription;
use Carbon\Carbon;

class SubscriptionService
{
    public function subscribe(Restaurant $restaurant, Plan $plan, string $billingCycle = 'monthly'): Subscription
    {
        // Anuluj aktywną subskrypcję
        $restaurant->subscription?->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
        ]);

        $subscription = $restaurant->subscription()->create([
            'plan_id' => $plan->id,
            'status' => 'active',
            'billing_cycle' => $billingCycle,
            'starts_at' => now(),
            'ends_at' => $this->calculateEndDate(now(), $billingCycle),
        ]);

        // Generuj pierwszą fakturę
        $this->generateInvoice($subscription);

        return $subscription;
    }

    /**
     * Rezygnacja z subskrypcji – usługa aktywna do końca okresu.
     */
    public function cancel(Subscription $subscription): void
    {
        $subscription->update([
            'status' => 'pending_cancellation',
            'cancelled_at' => now(),
        ]);
    }

    /**
     * Cofnij rezygnację (przed końcem okresu).
     */
    public function reactivate(Subscription $subscription): void
    {
        if ($subscription->status !== 'pending_cancellation') {
            return;
        }

        $subscription->update([
            'status' => 'active',
            'cancelled_at' => null,
        ]);
    }

    public function changePlan(Subscription $subscription, Plan $plan): Subscription
    {
        return $this->subscribe($subscription->restaurant, $plan, $subscription->billing_cycle);
    }

    /**
     * Odnawia subskrypcje, których okres się skończył.
     * Wywoływane codziennie przez scheduler.
     */
    public function renewExpired(): int
    {
        $count = 0;

        $expiredSubscriptions = Subscription::query()
            ->whereIn('status', ['active', 'pending_cancellation'])
            ->whereNotNull('ends_at')
            ->where('ends_at', '<=', now())
            ->with('plan', 'restaurant')
            ->get();

        foreach ($expiredSubscriptions as $subscription) {
            // Rezygnacja – zamknij subskrypcję i dezaktywuj restaurację
            if ($subscription->status === 'pending_cancellation') {
                $subscription->update(['status' => 'cancelled']);
                $subscription->restaurant->update(['is_active' => false]);
                $count++;
                continue;
            }

            // Plan darmowy – odnów bez faktury
            if ($subscription->plan->price_monthly === 0 && $subscription->plan->price_yearly === 0) {
                $subscription->update([
                    'starts_at' => now(),
                    'ends_at' => $this->calculateEndDate(now(), $subscription->billing_cycle),
                ]);
                $count++;
                continue;
            }

            // Plan płatny – odnów i wystaw fakturę
            $subscription->update([
                'starts_at' => now(),
                'ends_at' => $this->calculateEndDate(now(), $subscription->billing_cycle),
            ]);

            $this->generateInvoice($subscription);
            $count++;
        }

        return $count;
    }

    /**
     * Oznacza subskrypcje jako zaległe gdy faktura przeterminowana.
     */
    public function markPastDue(): int
    {
        $overdueInvoices = Invoice::query()
            ->where('status', 'sent')
            ->where('due_at', '<', now())
            ->with('subscription')
            ->get();

        $count = 0;

        foreach ($overdueInvoices as $invoice) {
            $invoice->update(['status' => 'overdue']);

            if ($invoice->subscription && $invoice->subscription->status === 'active') {
                $invoice->subscription->update(['status' => 'past_due']);
                $count++;
            }
        }

        return $count;
    }

    public function generateInvoice(Subscription $subscription): Invoice
    {
        $amount = $subscription->billing_cycle === 'yearly'
            ? ($subscription->plan->price_yearly ?? $subscription->plan->price_monthly * 12)
            : $subscription->plan->price_monthly;

        $lastInvoice = Invoice::orderByDesc('id')->first();
        $nextNumber = $lastInvoice
            ? (int) substr($lastInvoice->number, -4) + 1
            : 1;

        return Invoice::create([
            'subscription_id' => $subscription->id,
            'restaurant_id' => $subscription->restaurant_id,
            'number' => 'INV-' . now()->format('Y') . '-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT),
            'amount' => $amount,
            'status' => $amount === 0 ? 'paid' : 'sent',
            'issued_at' => now(),
            'due_at' => now()->addDays(14),
            'paid_at' => $amount === 0 ? now() : null,
        ]);
    }

    private function calculateEndDate(Carbon $from, string $billingCycle): Carbon
    {
        return $billingCycle === 'yearly'
            ? $from->copy()->addYear()
            : $from->copy()->addMonth();
    }
}
