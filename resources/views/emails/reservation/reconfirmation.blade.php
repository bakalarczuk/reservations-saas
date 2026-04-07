<x-mail::message>
# Potwierdź swoją rezerwację

Przypominamy o rezerwacji w **{{ $reservation->restaurant->name }}** jutro.

**Szczegóły:**

- **Data:** {{ $reservation->starts_at->format('d.m.Y') }}
- **Godzina:** {{ $reservation->starts_at->format('H:i') }}
- **Liczba osób:** {{ $reservation->party_size }}

Prosimy o potwierdzenie przybycia:

<x-mail::button :url="route('booking.reconfirm', [$reservation->restaurant->slug, $reservation->reconfirmation_token])">
Potwierdzam przybycie
</x-mail::button>

Jeśli nie możesz przyjść, anuluj rezerwację:

<x-mail::button :url="route('booking.cancel', [$reservation->restaurant->slug, $reservation->cancellation_token])" color="red">
Anuluję rezerwację
</x-mail::button>

Pozdrawiamy,<br>
{{ $reservation->restaurant->name }}
</x-mail::message>
