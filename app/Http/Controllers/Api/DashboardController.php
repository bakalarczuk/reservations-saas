<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ReservationResource;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $restaurant = $request->user()->restaurant;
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

        return response()->json([
            'stats' => [
                'today_count' => $todayReservations->count(),
                'today_guests' => $todayReservations->sum('party_size'),
                'tomorrow_count' => $tomorrowCount,
                'week_count' => $weekCount,
            ],
            'today_reservations' => ReservationResource::collection($todayReservations),
        ]);
    }
}
