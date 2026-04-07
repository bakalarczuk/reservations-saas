<?php

namespace App\Services;

use App\Models\Restaurant;
use App\Models\Table;
use Carbon\Carbon;

class AvailabilityService
{
    /**
     * Zwraca listę dostępnych slotów czasowych dla danej daty i liczby osób.
     */
    public function getAvailableSlots(Restaurant $restaurant, Carbon $date, int $partySize): array
    {
        $tz = $restaurant->timezone;
        $dayOfWeek = ($date->dayOfWeekIso - 1);

        $openingHour = $restaurant->openingHours()
            ->where('day_of_week', $dayOfWeek)
            ->where('is_closed', false)
            ->first();

        if (!$openingHour) {
            return [];
        }

        // Granice dnia w timezone restauracji → UTC
        $dayStart = $date->copy()->setTimezone($tz)->startOfDay()->utc();
        $dayEnd = $date->copy()->setTimezone($tz)->endOfDay()->utc();

        $blockedPeriods = $restaurant->blockedPeriods()
            ->where('starts_at', '<', $dayEnd)
            ->where('ends_at', '>', $dayStart)
            ->get();

        $tables = $restaurant->tables()
            ->where('is_active', true)
            ->where('capacity', '>=', $partySize)
            ->get();

        if ($tables->isEmpty()) {
            return [];
        }

        $existingReservations = $restaurant->reservations()
            ->where('starts_at', '>=', $dayStart)
            ->where('starts_at', '<=', $dayEnd)
            ->where('status', '!=', 'cancelled')
            ->get();

        // Generuj sloty w timezone restauracji
        $openTime = $date->copy()->setTimezone($tz)->setTimeFromTimeString($openingHour->open_time);
        $closeTime = $date->copy()->setTimezone($tz)->setTimeFromTimeString($openingHour->close_time);
        $lastSlotStart = $closeTime->copy()->subMinutes($restaurant->reservation_duration);

        $slots = [];
        $current = $openTime->copy();
        $nowLocal = Carbon::now($tz);

        while ($current <= $lastSlotStart) {
            // Pomiń przeszłe sloty na dziś
            if ($current < $nowLocal) {
                $current->addMinutes($restaurant->slot_interval);
                continue;
            }

            // Slot w UTC do porównań z bazą
            $slotStartUtc = $current->copy()->utc();
            $slotEndUtc = $slotStartUtc->copy()->addMinutes($restaurant->reservation_duration);

            $isBlocked = $blockedPeriods->contains(function ($blocked) use ($slotStartUtc, $slotEndUtc) {
                return $blocked->starts_at < $slotEndUtc && $blocked->ends_at > $slotStartUtc;
            });

            if (!$isBlocked) {
                $hasAvailableTable = $tables->contains(function ($table) use ($slotStartUtc, $slotEndUtc, $existingReservations) {
                    return !$existingReservations->contains(function ($reservation) use ($table, $slotStartUtc, $slotEndUtc) {
                        return $reservation->table_id === $table->id
                            && $reservation->starts_at < $slotEndUtc
                            && $reservation->ends_at > $slotStartUtc;
                    });
                });

                if ($hasAvailableTable) {
                    // Zwróć czas lokalny restauracji
                    $slots[] = $current->format('H:i');
                }
            }

            $current->addMinutes($restaurant->slot_interval);
        }

        return $slots;
    }

    /**
     * Sprawdza czy konkretny slot jest dostępny i zwraca dostępny stolik.
     */
    public function findAvailableTable(Restaurant $restaurant, Carbon $startsAt, int $partySize): ?Table
    {
        if (!$this->isOpenAt($restaurant, $startsAt)) {
            return null;
        }

        $endsAt = $startsAt->copy()->addMinutes($restaurant->reservation_duration);

        $isBlocked = $restaurant->blockedPeriods()
            ->where('starts_at', '<', $endsAt)
            ->where('ends_at', '>', $startsAt)
            ->exists();

        if ($isBlocked) {
            return null;
        }

        $tables = $restaurant->tables()
            ->where('is_active', true)
            ->where('capacity', '>=', $partySize)
            ->orderBy('capacity')
            ->get();

        $conflictingTableIds = $restaurant->reservations()
            ->where('status', '!=', 'cancelled')
            ->where('starts_at', '<', $endsAt)
            ->where('ends_at', '>', $startsAt)
            ->whereNotNull('table_id')
            ->pluck('table_id');

        return $tables->first(function ($table) use ($conflictingTableIds) {
            return !$conflictingTableIds->contains($table->id);
        });
    }

    /**
     * Waliduje czy restauracja jest otwarta w danym momencie.
     * $datetime powinien być w UTC.
     */
    public function isOpenAt(Restaurant $restaurant, Carbon $datetime): bool
    {
        $local = $datetime->copy()->setTimezone($restaurant->timezone);
        $dayOfWeek = ($local->dayOfWeekIso - 1);

        $openingHour = $restaurant->openingHours()
            ->where('day_of_week', $dayOfWeek)
            ->where('is_closed', false)
            ->first();

        if (!$openingHour) {
            return false;
        }

        $time = $local->format('H:i:s');

        return $time >= $openingHour->open_time && $time < $openingHour->close_time;
    }
}
