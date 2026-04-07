<?php

namespace App\Services;

use App\Mail\NewReservationNotification;
use App\Mail\ReservationCancelled;
use App\Mail\ReservationConfirmed;
use App\Mail\ReservationReconfirmation;
use App\Mail\ReservationReminder;
use App\Models\Reservation;
use Illuminate\Support\Facades\Mail;

class NotificationService
{
    public function sendConfirmationEmail(Reservation $reservation): void
    {
        Mail::to($reservation->guest_email)
            ->send(new ReservationConfirmed($reservation));
    }

    public function sendConfirmationSms(Reservation $reservation): void
    {
        // TODO: Integracja z SMSAPI.pl
    }

    public function sendCancellationEmail(Reservation $reservation): void
    {
        Mail::to($reservation->guest_email)
            ->send(new ReservationCancelled($reservation));
    }

    public function sendReminderEmail(Reservation $reservation): void
    {
        Mail::to($reservation->guest_email)
            ->send(new ReservationReminder($reservation));

        $reservation->update(['reminder_sent_at' => now()]);
    }

    public function sendReconfirmationEmail(Reservation $reservation): void
    {
        Mail::to($reservation->guest_email)
            ->send(new ReservationReconfirmation($reservation));

        $reservation->update(['reconfirmation_sent_at' => now()]);
    }

    public function notifyRestaurantNewReservation(Reservation $reservation): void
    {
        $restaurantEmail = $reservation->restaurant->email;

        Mail::to($restaurantEmail)
            ->send(new NewReservationNotification($reservation));
    }
}
