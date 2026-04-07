# Demo Video Script – RestaurantBook

**Czas: ~5 minut**
**Narzędzie: OBS / Loom / Screen Studio**
**Rozdzielczość: 1920x1080**

---

## Intro (15s)

> "RestaurantBook – SaaS do rezerwacji stolików dla restauracji. Multi-tenant, white label, z CRM gości i systemem anty-no-show. Pokażę pełny flow od rezerwacji przez gościa po zarządzanie przez restauratora i super admina."

---

## Scena 1: Widget rezerwacji (60s)

**Otwórz**: `http://localhost:8000/book/bella-italia`

1. Pokaż widget – nazwa restauracji, adres, opis
2. Wybierz datę (jutro) → sloty się ładują
3. Zwróć uwagę: "Przeszłe godziny nie są wyświetlane"
4. Wybierz 19:00 → slot podświetla się kolorem restauracji
5. Wypełnij dane: Jan Testowy, jan@test.pl, +48 501 234 567
6. Zarezerwuj → strona potwierdzenia

> "Gość rezerwuje w 30 sekund. Bez konta, bez logowania."

---

## Scena 2: Panel restauratora – Dashboard (60s)

**Zaloguj**: test@example.com / password

1. Dashboard → timeline dnia z rezerwacją "Jan Testowy" (status: Oczekująca)
2. Pokaż quick status change: Oczekująca → Potwierdzona → Przy stoliku
3. Pokaż kartę "Źródła rezerwacji" – Widget: 1
4. Szybko dodaj rezerwację z panelu: źródło "Telefon"

> "Restaurator widzi wszystko w jednym miejscu. Timeline dnia, szybka zmiana statusu, źródła rezerwacji."

---

## Scena 3: Guest CRM (45s)

1. Kliknij "Goście" w menu
2. Lista gości → Jan Testowy, 1 wizyta
3. Kliknij → profil: historia rezerwacji, statystyki
4. Dodaj tag "VIP" → Zapisz → złoty badge

> "Każda rezerwacja buduje profil gościa. VIP, blacklista, notatki."

---

## Scena 4: Stoliki i limity (30s)

1. Stoliki → lista z limitem "3/5 (Starter)"
2. Pokaż banner limitu
3. Krótko: "Na planie Pro – bez limitu"

---

## Scena 5: Ustawienia – White Label (45s)

1. Ustawienia → sekcja "Wygląd widgetu"
2. Zmień kolor główny na czerwony → podgląd aktualizuje się
3. Zmień kolor tekstu
4. Pokaż: "Ukryj branding – dostępne w planie Pro"
5. Przełącz na widget → kolory zmienione

> "Każda restauracja może mieć własny branding widgetu."

---

## Scena 6: Personel i uprawnienia (45s)

1. Personel → lista staff (Janek Wiśniewski)
2. Kliknij "Uprawnienia" → checkboxy per permission
3. Odznacz "Tworzenie" w Rezerwacjach → Zapisz
4. Krótko pokaż: staff nie widzi przycisku "Dodaj"

> "Właściciel kontroluje co każdy pracownik może robić. Granularnie."

---

## Scena 7: Super Admin Panel (60s)

**Zaloguj**: admin@example.com / password

1. Admin Dashboard → statystyki platformy, MRR
2. Restauracje → lista → kliknij Bella Italia
3. Pokaż zielony box z planem, dropdown zmiany planu
4. "Zarządzaj" → impersonacja → żółty banner → dashboard restauracji → "Zakończ"
5. Użytkownicy → lista z rolami (owner/staff)
6. Role → topic-based permissions (kafelki)
7. Plany → Starter/Pro z feature flags
8. Faktury → lista, oznacz jako opłaconą

> "Super admin zarządza całą platformą. Restauracje, użytkownicy, plany, faktury, role – wszystko z jednego panelu."

---

## Scena 8: Widget z social links (30s)

1. Widget page → linki do kanałów: Google, Facebook, Instagram
2. Kopiuj link Google → otwórz → widget z utm_source=google
3. Dashboard → źródło: "Google"

> "Restauracja udostępnia linki w swoich kanałach. System automatycznie trackuje skąd przychodzą rezerwacje."

---

## Scena 9: Subskrypcja (30s)

1. Subskrypcja → plan Starter, cena, daty
2. Wykorzystanie: stoliki, rezerwacje, features
3. "Zrezygnuj" → pokaż komunikat o końcu okresu → "Cofnij"

---

## Scena 10: Testy (15s)

Pokaż terminal:
```bash
php artisan test
```

> "75 automatycznych testów, 167 asercji. Pełne pokrycie krytycznych ścieżek."

---

## Outro (15s)

> "RestaurantBook. Direct booking, anti-no-show, guest CRM, multi-tenant SaaS. Laravel 12, Vue 3, Inertia.js, Tailwind CSS. Pełny stack, pełna architektura, gotowe do rozbudowy."

Pokaż: README na GitHubie, tech stack, architektura.

---

## Wskazówki nagrywania

- **Rozmiar czcionki przeglądarki**: 110-120% (żeby tekst był czytelny)
- **Zamknij inne karty** i niepotrzebne rozszerzenia
- **Dark mode IDE** jeśli pokazujesz kod
- **Muzyka**: cicha, ambient (opcjonalnie)
- **Tempo**: spokojne, nie spiesz się z klikaniem
- **Kursor**: pokaż co klikasz, nie lataj po ekranie
