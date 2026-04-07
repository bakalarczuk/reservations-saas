<x-mail::message>
# Rezerwacja anulowana

Twoja rezerwacja w **{{ $reservation->restaurant->name }}** została anulowana.

**Szczegóły anulowanej rezerwacji:**

- **Data:** {{ $reservation->starts_at->format('d.m.Y') }}
- **Godzina:** {{ $reservation->starts_at->format('H:i') }}
- **Liczba osób:** {{ $reservation->party_size }}

Zapraszamy do ponownej rezerwacji!

<x-mail::button :url="route('booking.show', $reservation->restaurant->slug)">
Zarezerwuj ponownie
</x-mail::button>

Pozdrawiamy,<br>
{{ $reservation->restaurant->name }}
</x-mail::message>
