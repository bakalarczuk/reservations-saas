# Scenariusze testowe RestaurantBook

## Konta testowe

| Konto | Email | Hasło | Rola |
|---|---|---|---|
| Owner | test@example.com | password | restaurant_owner |
| Admin | admin@example.com | password | super_admin |
| Staff | janek@wisniewski.pl | janek1234 | restaurant_staff |

---

## Widget rezerwacji

### 1. Rezerwacja przez widget
1. `http://localhost:8000/book/bella-italia`
2. Wybierz datę, liczbę osób → sloty się ładują
3. **Przeszłe godziny na dziś nie wyświetlają się**
4. Wybierz slot → formularz danych → telefon formatuje się automatycznie (+48 XXX XXX XXX)
5. Wyślij → strona "Rezerwacja potwierdzona"
6. Owner panel → Dashboard: toast + rezerwacja w timeline ze statusem "Oczekująca"

### 2. Duplikat rezerwacji
1. Złóż rezerwację (jan@test.pl, 18:00)
2. Złóż drugą tym samym emailem na 18:00 → "Masz już rezerwację na ten termin"

### 3. Blacklista
1. Owner → Goście → kliknij gościa → tag "Blacklista" → Zapisz (wymaga plan Pro)
2. Widget → rezerwacja tym emailem → "Nie możemy przyjąć rezerwacji"

### 4. Anulowanie
1. Sprawdź `storage/logs/laravel.log` → link do anulowania z emaila
2. Otwórz link → "Czy na pewno?" → "Tak, anuluj"
3. Status zmienia się na "Anulowana"

### 5. Brak dostępności
1. Zarezerwuj wszystkie stoliki na jedną godzinę
2. Widget → ta godzina znika z listy slotów

### 6. Restauracja nieaktywna
1. Admin → Restauracje → "Usuń natychmiast" plan
2. Widget → "Rezerwacje tymczasowo niedostępne"

### 7. White label
1. Owner (plan Pro) → Ustawienia → zmień kolor główny na czerwony
2. Widget → przyciski czerwone
3. Zmień kolor tekstu → tekst na przyciskach zmieniony
4. "Ukryj branding" → brak "Powered by RestaurantBook"
5. Na planie Starter → branding zablokowany z info "dostępne w planie Pro"

---

## Dashboard

### 8. Timeline dnia
1. Owner → Dashboard → rezerwacje pogrupowane godzinowo
2. Badge statusu + imię + osoby + stolik + dropdown zmiany statusu
3. Zmień: Oczekująca → Potwierdzona → Przy stoliku → Zakończona
4. Po "Zakończona" lub "Anulowana" → dropdown znika

### 9. Źródła rezerwacji
1. Rezerwacja z widgetu → źródło "Widget"
2. `?utm_source=google` → "Google"
3. `?utm_source=facebook` → "Facebook"
4. Panel → Dodaj rezerwację, źródło "Walk-in" → "Walk-in"
5. Panel → źródło "Telefon" → "Telefon"
6. Dashboard → karta "Źródła rezerwacji" z breakdown

### 10. Notyfikacje
1. Otwórz panel w jednej karcie
2. Złóż rezerwację przez widget w drugiej
3. Max 30s → toast "Nowa rezerwacja: ..." + dane na stronie odświeżają się

---

## Rezerwacje

### 11. CRUD
1. Rezerwacje → lista z filtrami (data, status, szukaj gościa)
2. Dodaj rezerwację z panelu (data, godzina, dane gościa, źródło, notatki)
3. Podgląd rezerwacji → szczegóły + zmiana statusu + edycja
4. Usuń rezerwację

### 12. Statusy
1. Flow: pending → confirmed → seated → completed
2. Alternatywne: pending → cancelled, confirmed → no_show
3. Po cancelled/completed → dropdown statusu znika (finalne)

---

## Guest CRM

### 13. Goście
1. Złóż rezerwację (nowy email) → Goście: nowy gość, 1 wizyta
2. Druga rezerwacja tym samym emailem → visit_count = 2
3. Profil gościa → historia rezerwacji, statystyki
4. Starter: tagi/notatki zablokowane
5. Pro: dodaj VIP → złoty badge na liście
6. Pro: dodaj Blacklista → blokuje rezerwacje z widgetu
7. Filtruj gości po tagu (VIP/Blacklista/Stały)

---

## Stoliki, godziny, blokady

### 14. Stoliki – limity planu
1. Starter (max 5) → dodaj do limitu → przycisk wyszarzony + żółty banner
2. Pro → limit znika
3. Dodaj/edytuj/usuń stolik
4. Aktywuj/dezaktywuj stolik

### 15. Godziny otwarcia
1. Godziny → 7 dni, edytuj godziny → Zapisz
2. Zaznacz "Zamknięte" przy dniu → widget: "Brak terminów" na ten dzień

### 16. Blokady
1. Dodaj blokadę (jutro 12:00-15:00)
2. Widget → jutro → sloty 12:00-14:30 znikają

---

## Personel

### 17. Zarządzanie staff
1. Owner → Personel → Dodaj (imię, email, hasło, rola: restaurant_staff)
2. Zaloguj jako staff → ograniczona nawigacja (brak Ustawień, Subskrypcji, Personelu, Widgetu)
3. Owner → Personel → Uprawnienia → odznacz "Tworzenie" w Rezerwacjach → Zapisz
4. Staff → przycisk "Dodaj" przy rezerwacjach znika
5. Owner → Personel → Usuń pracownika

### 18. Role
1. Admin → Role → lista z tematami dostępu
2. Nowa rola → wybierz tematy (kafelki) → Utwórz
3. Edytuj rolę → zmień tematy → "Dostęp" na liście aktualizuje się
4. Rola systemowa → nazwa nieedytowalna, tematy tak
5. Przypisz nową rolę do staff → staff widzi tylko wybrane sekcje

---

## Subskrypcja i plany

### 19. Subskrypcja (owner)
1. Owner → Subskrypcja → plan, cena, cykl, daty, wykorzystanie
2. "Zrezygnuj" → confirm → status "Rezygnacja na DD.MM.YYYY"
3. Info: "Usługa dostępna do..."
4. "Cofnij rezygnację" → "Aktywna"

### 20. Brak planu
1. Restauracja bez aktywnego planu → redirect na Subskrypcję z info "Aktywuj plan"
2. Inne sekcje panelu zablokowane

---

## Widget i linki

### 21. Linki rezerwacji
1. Owner → Widget → bezpośredni link, embed code
2. Linki do kanałów: Google, Facebook, Instagram z UTM
3. Kopiuj każdy → wklej w przeglądarkę → rezerwacja tagowana źródłem

### 22. Google Integration
1. Owner → strona Google Integration (plan Pro)
2. Link z UTM, instrukcja krok po kroku
3. Google Place ID w Ustawieniach

---

## Admin panel

### 23. Dashboard
1. Admin → `/admin` → statystyki: restauracje, użytkownicy, rezerwacje, MRR
2. Przychody: łączny, ten miesiąc, oczekujące

### 24. Restauracje
1. Lista z wyszukiwaniem → nazwa, miasto, owner, plan, stoliki, rezerwacje, status
2. "Dodaj restaurację" → formularz z wyborem ownera i planu
3. Podgląd → dane + aktywny plan (zielony box) + dropdown zmiany planu
4. "Zarządzaj" → impersonacja (żółty banner) → panel restauracji → "Zakończ"
5. "Anuluj (koniec okresu)" → pending_cancellation
6. "Usuń natychmiast" → cancelled + is_active=false, dropdown czysty
7. Przypisz plan ponownie → is_active=true, zielony box

### 25. Użytkownicy
1. Lista → imię, email, rola, restauracja (owner/staff), status
2. Dodaj → imię, email, hasło, rola → uprawnienia z roli widoczne
3. Edytuj uprawnienia → checkboxy ról + checkboxy permissions per temat
4. Zablokuj → user wylogowany, nie może się zalogować
5. Odblokuj → może się zalogować

### 26. Plany
1. Lista planów → Starter, Pro + feature flagi
2. Nowy plan → nazwa, slug, ceny PLN, limity, feature checkboxy
3. Edytuj plan → zmień cenę → widoczne wszędzie
4. Usuń plan (tylko bez subskrypcji)

### 27. Faktury
1. Lista → numer, restauracja, kwota, status, data
2. Podgląd → szczegóły + "Oznacz jako opłaconą"
3. Usuń fakturę (z listy lub podglądu) → potwierdzenie → znika

### 28. Subskrypcje
1. Lista → restauracja, plan, cykl, status, data
2. Podgląd → zmień plan z dropdowna

### 29. Role
1. Lista ról z tematami dostępu i liczbą użytkowników
2. Nowa rola → tematy (kafelki) → Utwórz
3. Edytuj → zmień tematy
4. Usuń (tylko bez użytkowników i nie-systemowa)

---

## Reconfirmation (tinker)

### 30. Potwierdzenie przybycia
```bash
php artisan tinker
$r = App\Models\Reservation::latest()->first();
$r->update(['reconfirmation_token' => Str::uuid(), 'reconfirmation_sent_at' => now()]);
echo $r->reconfirmation_token;
```
1. Otwórz: `http://localhost:8000/book/bella-italia/reconfirm/{token}`
2. "Dziękujemy za potwierdzenie" → reconfirmed_at ustawione, status → confirmed

### 31. Auto-blacklist no-show
```bash
php artisan tinker
$restaurant = App\Models\Restaurant::first();
$restaurant->update(['auto_blacklist_after_no_shows' => 2]);
$guest = App\Models\Guest::first();
app(App\Services\GuestService::class)->incrementNoShowCount($guest);
app(App\Services\GuestService::class)->incrementNoShowCount($guest);
$guest->fresh()->tags; // ['blacklist']
```

---

## Logowanie

### 32. Logowanie i dostęp
1. Wpisz email + hasło → Enter → loguje (nie trzeba klikać przycisku)
2. Zablokowany user → "Twoje konto zostało zablokowane"
3. Super admin bez restauracji → redirect do `/admin`
4. Owner bez planu → redirect do Subskrypcji z info "Aktywuj plan"
