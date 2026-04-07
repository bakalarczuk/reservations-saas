<?php

namespace App\Mail;

use App\Models\Reservation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewReservationNotification extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Reservation $reservation,
    ) {}

    public function envelope(): Envelope
    {
        $r = $this->reservation;
        $date = $r->starts_at->format('d.m.Y');
        $time = $r->starts_at->format('H:i');

        return new Envelope(
            subject: "Nowa rezerwacja: {$r->guest_name}, {$date} {$time}",
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.reservation.new-notification',
        );
    }
}
