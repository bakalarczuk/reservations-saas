<x-mail::message>
# Potwierdzenie rezerwacji

Dziękujemy za rezerwację w **{{ $reservation->restaurant->name }}**!

**Szczegóły rezerwacji:**

- **Data:** {{ $reservation->starts_at->format('d.m.Y') }}
- **Godzina:** {{ $reservation->starts_at->format('H:i') }} – {{ $reservation->ends_at->format('H:i') }}
- **Liczba osób:** {{ $reservation->party_size }}
- **Adres:** {{ $reservation->restaurant->address }}, {{ $reservation->restaurant->city }}

@if($reservation->notes)
**Twoja notatka:** {{ $reservation->notes }}
@endif

Jeśli chcesz anulować rezerwację, kliknij poniższy przycisk:

<x-mail::button :url="route('booking.cancel', [$reservation->restaurant->slug, $reservation->cancellation_token])">
Anuluj rezerwację
</x-mail::button>

Do zobaczenia!<br>
{{ $reservation->restaurant->name }}
</x-mail::message>
