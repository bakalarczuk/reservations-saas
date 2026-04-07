<?php

namespace App\Http\Controllers;

use App\Http\Traits\ResolvesRestaurant;
use Carbon\Carbon;
use Inertia\Inertia;

class DashboardController extends Controller
{
    use ResolvesRestaurant;

    public function index()
    {
        $restaurant = $this->currentRestaurant();

        if (!$restaurant) {
            $user = auth()->user();
            if ($user->hasRole('super_admin')) {
                return redirect()->route('admin.dashboard');
            }
            return redirect()->route('onboarding');
        }

        $today = Carbon::today();
        $tomorrow = Carbon::tomorrow();
        $weekEnd = Carbon::now()->endOfWeek();

        $todayReservations = $restaurant->reservations()
            ->whereDate('starts_at', $today)
            ->whereIn('status', ['pending', 'confirmed'])
            ->orderBy('starts_at')
            ->with('table')
            ->get();

        $tomorrowCount = $restaurant->reservations()
            ->whereDate('starts_at', $tomorrow)
            ->whereIn('status', ['pending', 'confirmed'])
            ->count();

        $weekCount = $restaurant->reservations()
            ->whereBetween('starts_at', [$today, $weekEnd])
            ->whereIn('status', ['pending', 'confirmed'])
            ->count();

        $recentReservations = $restaurant->reservations()
            ->orderByDesc('created_at')
            ->limit(10)
            ->with('table')
            ->get();

        $sourcesThisMonth = $restaurant->reservations()
            ->where('created_at', '>=', Carbon::now()->startOfMonth())
            ->where('status', '!=', 'cancelled')
            ->selectRaw('source, count(*) as count')
            ->groupBy('source')
            ->pluck('count', 'source');

        return Inertia::render('Dashboard/Index', [
            'stats' => [
                'today_count' => $todayReservations->count(),
                'today_guests' => $todayReservations->sum('party_size'),
                'tomorrow_count' => $tomorrowCount,
                'week_count' => $weekCount,
            ],
            'todayReservations' => $todayReservations,
            'recentReservations' => $recentReservations,
            'sources' => $sourcesThisMonth,
        ]);
    }

    public function pollNewReservations()
    {
        $restaurant = $this->currentRestaurant();

        if (!$restaurant) {
            return response()->json(['count' => 0, 'latest' => null]);
        }

        $latest = $restaurant->reservations()
            ->where('created_at', '>=', now()->subMinutes(1))
            ->orderByDesc('created_at')
            ->first();

        return response()->json([
            'count' => $restaurant->reservations()
                ->where('created_at', '>=', now()->subMinutes(1))
                ->count(),
            'latest' => $latest ? [
                'guest_name' => $latest->guest_name,
                'party_size' => $latest->party_size,
                'starts_at' => $latest->starts_at->format('d.m H:i'),
            ] : null,
        ]);
    }
}
