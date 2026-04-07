<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HasRestaurant
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()->hasRole('super_admin')) {
            return $next($request);
        }

        $restaurant = $request->user()->currentRestaurant();

        if (!$restaurant) {
            return redirect()->route('onboarding');
        }

        // Sprawdź aktywną subskrypcję
        $subscription = $restaurant->subscription;
        if (!$subscription || !in_array($subscription->status, ['active', 'trialing', 'pending_cancellation'])) {
            // Pozwól na dostęp do subskrypcji żeby mogli aktywować plan
            if ($request->routeIs('subscription*')) {
                return $next($request);
            }
            return redirect()->route('subscription')
                ->with('success', 'Aktywuj plan, aby korzystać z systemu.');
        }

        return $next($request);
    }
}
