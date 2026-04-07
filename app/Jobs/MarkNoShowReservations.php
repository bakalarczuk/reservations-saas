<?php

namespace App\Jobs;

use App\Models\Restaurant;
use App\Services\GuestService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class MarkNoShowReservations implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(GuestService $guestService): void
    {
        $restaurants = Restaurant::where('is_active', true)->get();

        foreach ($restaurants as $restaurant) {
            $threshold = now()->subMinutes($restaurant->no_show_threshold_minutes);

            $noShows = $restaurant->reservations()
                ->whereIn('status', ['pending', 'confirmed'])
                ->where('starts_at', '<', $threshold)
                ->with('guest')
                ->get();

            foreach ($noShows as $reservation) {
                $reservation->update(['status' => 'no_show']);

                if ($reservation->guest) {
                    $guestService->incrementNoShowCount($reservation->guest);
                }
            }
        }
    }
}
