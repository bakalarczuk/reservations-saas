<?php

namespace App\Jobs;

use App\Models\Reservation;
use App\Services\NotificationService;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendDailyReminders implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(NotificationService $service): void
    {
        $tomorrow = Carbon::tomorrow();

        $reservations = Reservation::query()
            ->whereDate('starts_at', $tomorrow)
            ->whereIn('status', ['pending', 'confirmed'])
            ->whereNull('reminder_sent_at')
            ->with('restaurant')
            ->get();

        foreach ($reservations as $reservation) {
            $service->sendReminderEmail($reservation);
        }
    }
}
