<x-mail::message>
# Przypomnienie o rezerwacji

Przypominamy o jutrzejszej rezerwacji w **{{ $reservation->restaurant->name }}**.

**Szczegóły rezerwacji:**

- **Data:** {{ $reservation->starts_at->format('d.m.Y') }}
- **Godzina:** {{ $reservation->starts_at->format('H:i') }} – {{ $reservation->ends_at->format('H:i') }}
- **Liczba osób:** {{ $reservation->party_size }}
- **Adres:** {{ $reservation->restaurant->address }}, {{ $reservation->restaurant->city }}

Jeśli nie możesz przyjść, prosimy o anulowanie rezerwacji:

<x-mail::button :url="route('booking.cancel', [$reservation->restaurant->slug, $reservation->cancellation_token])">
Anuluj rezerwację
</x-mail::button>

Do zobaczenia!<br>
{{ $reservation->restaurant->name }}
</x-mail::message>
