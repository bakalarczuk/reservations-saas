<x-mail::message>
# Nowa rezerwacja

Otrzymałeś nową rezerwację!

**Dane gościa:**

- **Imię i nazwisko:** {{ $reservation->guest_name }}
- **Email:** {{ $reservation->guest_email }}
- **Telefon:** {{ $reservation->guest_phone }}

**Szczegóły rezerwacji:**

- **Data:** {{ $reservation->starts_at->format('d.m.Y') }}
- **Godzina:** {{ $reservation->starts_at->format('H:i') }} – {{ $reservation->ends_at->format('H:i') }}
- **Liczba osób:** {{ $reservation->party_size }}
- **Stolik:** {{ $reservation->table?->name ?? 'Nieprzypisany' }}

@if($reservation->notes)
**Notatka od gościa:** {{ $reservation->notes }}
@endif

<x-mail::button :url="route('reservations.show', $reservation->id)">
Zobacz w panelu
</x-mail::button>

Pozdrawiamy,<br>
{{ config('app.name') }}
</x-mail::message>
