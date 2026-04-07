<?php

namespace App\Services;

use App\Exceptions\AvailabilityException;
use App\Jobs\SendReservationCancelledEmail;
use App\Jobs\SendReservationConfirmationEmail;
use App\Jobs\SendReservationConfirmationSms;
use App\Jobs\SendRestaurantNotificationEmail;
use App\Models\Reservation;
use App\Models\Restaurant;
use Carbon\Carbon;
use Illuminate\Support\Str;

class ReservationService
{
    public function __construct(
        protected AvailabilityService $availabilityService,
        protected PlanLimitsService $planLimitsService,
        protected GuestService $guestService,
    ) {}

    /**
     * Tworzy rezerwację.
     *
     * @throws AvailabilityException
     */
    public function create(Restaurant $restaurant, array $data): Reservation
    {
        // Sprawdź blacklistę
        if ($this->guestService->isBlacklisted($restaurant, $data['guest_email'], $data['guest_phone'])) {
            throw new AvailabilityException('Przepraszamy, nie możemy przyjąć rezerwacji. Skontaktuj się z restauracją.');
        }

        if (!$this->planLimitsService->canAcceptReservation($restaurant)) {
            throw new AvailabilityException('Restauracja osiągnęła miesięczny limit rezerwacji w aktualnym planie.');
        }

        $startsAt = Carbon::parse($data['date'] . ' ' . $data['time'], $restaurant->timezone)->utc();
        $endsAt = $startsAt->copy()->addMinutes($restaurant->reservation_duration);

        // Sprawdź czy gość nie ma już rezerwacji na ten termin
        $existingByGuest = $restaurant->reservations()
            ->where('status', '!=', 'cancelled')
            ->where('starts_at', '<', $endsAt)
            ->where('ends_at', '>', $startsAt)
            ->where(function ($q) use ($data) {
                $q->where('guest_email', $data['guest_email'])
                    ->orWhere('guest_phone', $data['guest_phone']);
            })
            ->exists();

        if ($existingByGuest) {
            throw new AvailabilityException('Masz już rezerwację na ten termin.');
        }

        $table = $this->availabilityService->findAvailableTable(
            $restaurant,
            $startsAt,
            $data['party_size'],
        );

        if (!$table) {
            throw new AvailabilityException('Przepraszamy, wybrany termin nie jest już dostępny. Proszę wybrać inny.');
        }

        $reservation = $restaurant->reservations()->create([
            'table_id' => $table->id,
            'guest_name' => $data['guest_name'],
            'guest_email' => $data['guest_email'],
            'guest_phone' => $data['guest_phone'],
            'party_size' => $data['party_size'],
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
            'status' => 'pending',
            'source' => $data['source'] ?? 'widget',
            'notes' => $data['notes'] ?? null,
            'cancellation_token' => Str::uuid(),
        ]);

        // Link guest
        $guest = $this->guestService->findOrCreateForReservation($restaurant, $data);
        $reservation->update(['guest_id' => $guest->id]);
        $this->guestService->updateStatsAfterReservation($guest, $reservation);

        SendReservationConfirmationEmail::dispatch($reservation)->onQueue('notifications');
        SendReservationConfirmationSms::dispatch($reservation)->onQueue('notifications');
        SendRestaurantNotificationEmail::dispatch($reservation)->onQueue('notifications');

        return $reservation;
    }

    /**
     * Anuluje rezerwację przez token.
     */
    public function cancelByToken(string $token): Reservation
    {
        $reservation = Reservation::where('cancellation_token', $token)
            ->where('status', '!=', 'cancelled')
            ->firstOrFail();

        $reservation->update(['status' => 'cancelled']);

        SendReservationCancelledEmail::dispatch($reservation)->onQueue('notifications');

        return $reservation;
    }

    /**
     * Zmienia status rezerwacji (z panelu).
     */
    public function updateStatus(Reservation $reservation, string $status): Reservation
    {
        $reservation->update(['status' => $status]);

        return $reservation;
    }
}
