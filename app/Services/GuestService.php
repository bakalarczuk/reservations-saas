<?php

namespace App\Services;

use App\Models\Guest;
use App\Models\Reservation;
use App\Models\Restaurant;

class GuestService
{
    public function findOrCreateForReservation(Restaurant $restaurant, array $data): Guest
    {
        // Match by email first
        $guest = null;

        if (!empty($data['guest_email'])) {
            $guest = $restaurant->guests()->where('email', $data['guest_email'])->first();
        }

        // Fallback: match by phone if no email match
        if (!$guest && !empty($data['guest_phone'])) {
            $guest = $restaurant->guests()->where('phone', $data['guest_phone'])->whereNull('email')->first();
        }

        if ($guest) {
            $guest->update(['name' => $data['guest_name']]);
            return $guest;
        }

        return $restaurant->guests()->create([
            'name' => $data['guest_name'],
            'email' => $data['guest_email'] ?? null,
            'phone' => $data['guest_phone'] ?? null,
        ]);
    }

    public function updateStatsAfterReservation(Guest $guest, Reservation $reservation): void
    {
        $guest->increment('visit_count');
        $guest->update(['last_visit_at' => now()]);

        // Recalculate average party size
        $avg = $guest->reservations()
            ->where('status', '!=', 'cancelled')
            ->avg('party_size');

        $guest->update(['average_party_size' => round($avg, 1)]);
    }

    public function incrementNoShowCount(Guest $guest): void
    {
        $guest->increment('no_show_count');

        $threshold = $guest->restaurant->auto_blacklist_after_no_shows ?? null;

        if ($threshold && $guest->no_show_count >= $threshold) {
            $tags = $guest->tags ?? [];
            if (!in_array('blacklist', $tags)) {
                $tags[] = 'blacklist';
                $guest->update(['tags' => $tags]);
            }
        }
    }

    public function isBlacklisted(Restaurant $restaurant, string $email, string $phone): bool
    {
        return $restaurant->guests()
            ->where(function ($q) use ($email, $phone) {
                $q->where('email', $email)
                    ->orWhere('phone', $phone);
            })
            ->get()
            ->contains(fn ($guest) => $guest->isBlacklisted());
    }
}
