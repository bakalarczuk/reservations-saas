<?php

namespace App\Jobs;

use App\Models\Restaurant;
use App\Services\NotificationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Str;

class SendReconfirmationEmails implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(NotificationService $service): void
    {
        $restaurants = Restaurant::where('is_active', true)
            ->whereHas('subscription', function ($q) {
                $q->where('status', 'active');
            })
            ->whereHas('subscription.plan', function ($q) {
                $q->where('reconfirmation_enabled', true);
            })
            ->get();

        foreach ($restaurants as $restaurant) {
            $hoursBefore = $restaurant->reconfirmation_hours_before;
            $targetTime = now()->addHours($hoursBefore);

            $reservations = $restaurant->reservations()
                ->whereIn('status', ['pending', 'confirmed'])
                ->whereNull('reconfirmation_sent_at')
                ->whereNull('reconfirmed_at')
                ->whereBetween('starts_at', [
                    $targetTime->copy()->subMinutes(8),
                    $targetTime->copy()->addMinutes(8),
                ])
                ->get();

            foreach ($reservations as $reservation) {
                $reservation->update(['reconfirmation_token' => Str::uuid()]);
                $service->sendReconfirmationEmail($reservation);
            }
        }
    }
}
