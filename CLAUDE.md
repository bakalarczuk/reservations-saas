# RestaurantBook – SaaS System Rezerwacji Stolików

## Cel projektu

RestaurantBook to wielotenantowy SaaS umożliwiający restauracjom zarządzanie rezerwacjami stolików online. Rozwiązuje problem konieczności telefonicznej lub osobistej rezerwacji – goście mogą rezerwować stolik 24/7 przez widget osadzony na stronie restauracji lub bezpośredni link.

---

## Stack technologiczny

| Warstwa | Technologia |
|---|---|
| Backend | Laravel 11 |
| Frontend | Vue 3 + Inertia.js |
| Baza danych | MySQL 8 |
| Auth | Laravel Breeze + Sanctum (API) |
| CSS | Tailwind CSS |
| Real-time | Laravel Echo + Pusher (v2, na razie nie w MVP) |
| Email | Mailgun lub Resend (przez Laravel Mail) |
| SMS | SMSAPI.pl (polska bramka SMS) |
| Płatności | Przelewy24 lub Stripe |
| Hosting | Laravel Forge + DigitalOcean lub Oracle Cloud |
| Queue | Laravel Queue + Redis (dla emaili i SMS) |

---

## Architektura – multitenancy

Każda restauracja to osobny tenant. Izolacja przez `restaurant_id` na poziomie modeli i middleware. Nie używamy osobnych baz danych – jedna baza, wspólne tabele, filtrowanie po `restaurant_id`.

Każdy zalogowany użytkownik (właściciel) ma przypisaną jedną restaurację (`restaurants.user_id`). W przyszłości możliwe rozszerzenie na wiele restauracji per użytkownik.

---

## Struktura bazy danych

### Tabela: `users`
Standardowa tabela Laravel Breeze.
```
id, name, email, password, email_verified_at, remember_token, timestamps
```

### Tabela: `restaurants`
```
id
user_id          (FK → users, cascade delete)
name             (string, wymagane)
slug             (string, unique – używany w URL widgetu)
description      (text, nullable)
address          (string)
city             (string)
phone            (string)
email            (string)
logo             (string, nullable – ścieżka do pliku)
timezone         (string, default: 'Europe/Warsaw')
reservation_duration  (int, minuty – domyślny czas trwania rezerwacji, default: 90)
slot_interval    (int, minuty – co ile minut zaczyna się nowy slot, default: 30)
max_party_size   (int, default: 20)
is_active        (bool, default: true)
timestamps
```

### Tabela: `tables`
```
id
restaurant_id    (FK → restaurants, cascade delete)
name             (string, np. "Stolik 1", "Przy oknie", "Taras 3")
capacity         (int – max liczba osób)
is_active        (bool – czy stolik jest dostępny do rezerwacji)
sort_order       (int – kolejność wyświetlania)
timestamps
```

### Tabela: `opening_hours`
Jeden rekord per dzień tygodnia per restauracja.
```
id
restaurant_id    (FK → restaurants, cascade delete)
day_of_week      (int, 0=poniedziałek, 6=niedziela)
open_time        (time)
close_time       (time)
is_closed        (bool – czy restauracja jest zamknięta tego dnia)
timestamps
```

### Tabela: `blocked_periods`
Wyjątki od harmonogramu – święta, urlopy, remonty.
```
id
restaurant_id    (FK → restaurants, cascade delete)
starts_at        (datetime)
ends_at          (datetime)
reason           (string, nullable – wyświetlane w panelu, nie dla gościa)
timestamps
```

### Tabela: `reservations`
```
id
restaurant_id    (FK → restaurants, cascade delete)
table_id         (FK → tables, nullable – null jeśli restauracja nie przypisała stolika)
guest_name       (string)
guest_email      (string)
guest_phone      (string)
party_size       (int)
starts_at        (datetime)
ends_at          (datetime – starts_at + reservation_duration restauracji)
status           (enum: pending, confirmed, cancelled, no_show)
notes            (text, nullable – notatka od gościa)
internal_notes   (text, nullable – notatka od restauracji, niewidoczna dla gościa)
cancellation_token  (uuid, unique – do anulowania bez logowania)
reminder_sent_at (datetime, nullable)
timestamps
```

---

## Modele Eloquent i relacje

```php
// Restaurant
belongsTo(User::class)
hasMany(Table::class)
hasMany(OpeningHour::class)
hasMany(BlockedPeriod::class)
hasMany(Reservation::class)

// Table
belongsTo(Restaurant::class)
hasMany(Reservation::class)

// Reservation
belongsTo(Restaurant::class)
belongsTo(Table::class)  // nullable
```

---

## Routing

```php
// routes/web.php

// === PUBLIC – widget rezerwacji (bez auth) ===
Route::prefix('book/{restaurant:slug}')->name('booking.')->group(function () {
    Route::get('/', [BookingController::class, 'show'])->name('show');
    Route::get('/slots', [BookingController::class, 'slots'])->name('slots');
    Route::post('/', [BookingController::class, 'store'])->name('store');
    Route::get('/cancel/{token}', [BookingController::class, 'cancel'])->name('cancel');
    Route::post('/cancel/{token}', [BookingController::class, 'confirmCancel'])->name('confirm-cancel');
    Route::get('/confirmed', [BookingController::class, 'confirmed'])->name('confirmed');
});

// === AUTH – panel restauracji ===
Route::middleware(['auth', 'verified'])->group(function () {

    // Onboarding – tworzenie restauracji po pierwszym logowaniu
    Route::get('/onboarding', [OnboardingController::class, 'show'])->name('onboarding');
    Route::post('/onboarding', [OnboardingController::class, 'store']);

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Wszystkie poniższe wymagają istnienia restauracji (middleware: has-restaurant)
    Route::middleware(['has-restaurant'])->group(function () {

        // Rezerwacje
        Route::resource('reservations', ReservationController::class);
        Route::patch('reservations/{reservation}/status', [ReservationController::class, 'updateStatus'])
            ->name('reservations.update-status');

        // Stoliki
        Route::resource('tables', TableController::class)->except(['show']);

        // Godziny otwarcia
        Route::get('opening-hours', [OpeningHourController::class, 'index'])->name('opening-hours.index');
        Route::put('opening-hours', [OpeningHourController::class, 'update'])->name('opening-hours.update');

        // Zablokowane okresy
        Route::resource('blocked-periods', BlockedPeriodController::class)->except(['show']);

        // Ustawienia restauracji
        Route::get('settings', [RestaurantController::class, 'edit'])->name('settings');
        Route::put('settings', [RestaurantController::class, 'update']);
        Route::post('settings/logo', [RestaurantController::class, 'uploadLogo']);

        // Widget – instrukcja osadzenia
        Route::get('widget', [WidgetController::class, 'index'])->name('widget');
    });
});
```

---

## API (REST JSON)

Endpointy API w `routes/api.php`. Autentykacja przez Laravel Sanctum (tokeny Bearer). Wersjonowanie przez prefix `/api/v1`. Wszystkie odpowiedzi w formacie JSON, z wykorzystaniem API Resources.

### Autentykacja (`/api/v1/auth`)

```php
Route::post('/auth/login', [Api\AuthController::class, 'login']);       // zwraca token Sanctum
Route::post('/auth/register', [Api\AuthController::class, 'register']); // rejestracja + token
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/auth/logout', [Api\AuthController::class, 'logout']);  // revoke token
    Route::get('/auth/user', [Api\AuthController::class, 'user']);       // dane zalogowanego usera
});
```

### Endpointy publiczne – rezerwacja gościa (`/api/v1/book`)

Bez autentykacji. Rate limiting: 10 req/min per IP.

```php
Route::prefix('book/{restaurant:slug}')->group(function () {
    Route::get('/', [Api\BookingController::class, 'show']);              // dane restauracji
    Route::get('/slots', [Api\BookingController::class, 'slots']);        // dostępne sloty
    Route::post('/', [Api\BookingController::class, 'store']);            // złóż rezerwację
    Route::post('/cancel/{token}', [Api\BookingController::class, 'cancel']); // anuluj rezerwację
});
```

### Endpointy panelu właściciela (`/api/v1`) – auth:sanctum + has-restaurant

```php
Route::middleware(['auth:sanctum', 'has-restaurant'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [Api\DashboardController::class, 'index']);

    // Restauracja (profil własnej restauracji)
    Route::get('/restaurant', [Api\RestaurantController::class, 'show']);
    Route::put('/restaurant', [Api\RestaurantController::class, 'update']);
    Route::post('/restaurant/logo', [Api\RestaurantController::class, 'uploadLogo']);

    // Rezerwacje
    Route::apiResource('reservations', Api\ReservationController::class);
    Route::patch('reservations/{reservation}/status', [Api\ReservationController::class, 'updateStatus']);

    // Stoliki
    Route::apiResource('tables', Api\TableController::class)->except(['show']);

    // Godziny otwarcia
    Route::get('opening-hours', [Api\OpeningHourController::class, 'index']);
    Route::put('opening-hours', [Api\OpeningHourController::class, 'update']);

    // Zablokowane okresy
    Route::apiResource('blocked-periods', Api\BlockedPeriodController::class)->except(['show']);
});
```

### Kontrolery API (`App\Http\Controllers\Api`)

Kontrolery API w osobnym namespace `Api`. Każdy zwraca JSON przez API Resources – nie Inertia. Logika biznesowa współdzielona z web (te same serwisy: `AvailabilityService`, `ReservationService`, `NotificationService`). FormRequests mogą być współdzielone lub osobne (z `wantsJson()` auto-detection).

### API Resources (`App\Http\Resources`)

```php
RestaurantResource::class       // dane restauracji (publiczne + rozszerzone dla właściciela)
ReservationResource::class      // rezerwacja (ukrywa internal_notes dla gościa)
ReservationCollection::class    // lista rezerwacji z paginacją
TableResource::class
OpeningHourResource::class
BlockedPeriodResource::class
DashboardResource::class        // statystyki dashboardu
```

### Konwencje API

- Paginacja: `?page=1&per_page=25` – domyślnie 25, max 100
- Filtrowanie rezerwacji: `?date=2026-03-17&status=confirmed`
- Sortowanie: `?sort=-starts_at` (prefix `-` = desc)
- Odpowiedzi błędów: `{ "message": "...", "errors": { "field": ["..."] } }` – komunikaty po polsku
- HTTP status codes: 200, 201, 204, 400, 401, 403, 404, 422, 429
- Daty w odpowiedziach: ISO 8601 (`2026-03-17T18:00:00+01:00`) z timezone restauracji

### Tabela: `personal_access_tokens`

Standardowa tabela Sanctum – migracja dostarczana przez pakiet.

```
id, tokenable_type, tokenable_id, name, token (hash), abilities, last_used_at, expires_at, timestamps
```

### Testy API

```bash
php artisan test --filter ApiBookingControllerTest
php artisan test --filter ApiReservationControllerTest
php artisan test --filter ApiAuthControllerTest
```

---

## Kontrolery – opis odpowiedzialności

### `BookingController` (public)
- `show` – renderuje stronę widgetu (Vue/Inertia), przekazuje dane restauracji
- `slots` – endpoint AJAX/Inertia, zwraca dostępne sloty dla wybranej daty i liczby osób
- `store` – tworzy rezerwację, wysyła emaile i SMS potwierdzające
- `cancel` / `confirmCancel` – anulowanie przez token z emaila

### `DashboardController`
- `index` – statystyki: rezerwacje dziś, jutro, ten tydzień; ostatnie rezerwacje; szybkie akcje

### `ReservationController`
- Pełny CRUD z filtrowaniem po dacie, statusie
- `updateStatus` – zmiana statusu (confirmed/cancelled/no_show) przez panel

### `TableController`
- Zarządzanie stolikami: dodawanie, edycja, dezaktywacja, zmiana kolejności (drag & drop w v2)

### `OpeningHourController`
- Jeden formularz z 7 wierszami (po jednym na dzień tygodnia)
- Bulk update przez `PUT /opening-hours`

### `BlockedPeriodController`
- CRUD dla wyjątków w harmonogramie

### `RestaurantController`
- Edycja profilu restauracji, upload logo

### `OnboardingController`
- Formularz tworzenia restauracji po pierwszym logowaniu użytkownika

---

## Serwisy – logika biznesowa

### `AvailabilityService`

Najważniejszy serwis w aplikacji.

```php
class AvailabilityService
{
    /**
     * Zwraca listę dostępnych slotów czasowych dla danej daty i liczby osób.
     * 
     * Algorytm:
     * 1. Pobierz godziny otwarcia dla dnia tygodnia
     * 2. Sprawdź czy cały dzień lub część nie jest w blocked_periods
     * 3. Pobierz stoliki z capacity >= $partySize i is_active = true
     * 4. Generuj sloty co slot_interval minut między open_time a (close_time - reservation_duration)
     * 5. Dla każdego slotu sprawdź czy istnieje co najmniej jeden stolik bez kolizji
     * 6. Kolizja: reservation.starts_at < slot_end AND reservation.ends_at > slot_start
     *    AND status NOT IN ('cancelled')
     * 7. Zwróć listę dostępnych slotów jako Carbon instances lub string HH:MM
     */
    public function getAvailableSlots(Restaurant $restaurant, Carbon $date, int $partySize): array

    /**
     * Sprawdza czy konkretny slot jest dostępny i zwraca dostępny stolik.
     * Używane przy składaniu rezerwacji do potwierdzenia że slot nie został
     * zajęty między wyborem a submitem formularza.
     * Zwraca Table lub null jeśli brak dostępności.
     */
    public function findAvailableTable(Restaurant $restaurant, Carbon $startsAt, int $partySize): ?Table

    /**
     * Waliduje czy restauracja jest otwarta w danym momencie.
     */
    public function isOpenAt(Restaurant $restaurant, Carbon $datetime): bool
}
```

### `ReservationService`

```php
class ReservationService
{
    /**
     * Tworzy rezerwację. 
     * - Wywołuje AvailabilityService::findAvailableTable
     * - Jeśli brak miejsca – rzuca AvailabilityException
     * - Przypisuje stolik, generuje cancellation_token (Str::uuid())
     * - Oblicza ends_at na podstawie reservation_duration restauracji
     * - Dispatches: SendReservationConfirmationEmail, SendReservationConfirmationSms
     * - Dispatches: SendRestaurantNewReservationNotification
     */
    public function create(Restaurant $restaurant, array $data): Reservation

    /**
     * Anuluje rezerwację przez token.
     * - Sprawdza czy token istnieje i rezerwacja nie jest już anulowana
     * - Zmienia status na 'cancelled'
     * - Dispatches: SendReservationCancelledEmail (do gościa i restauracji)
     */
    public function cancelByToken(string $token): Reservation
}
```

### `NotificationService`

```php
class NotificationService
{
    public function sendConfirmationEmail(Reservation $reservation): void
    public function sendConfirmationSms(Reservation $reservation): void
    public function sendCancellationEmail(Reservation $reservation): void
    public function sendReminderEmail(Reservation $reservation): void  // wywoływane przez scheduler
    public function notifyRestaurantNewReservation(Reservation $reservation): void
}
```

---

## Jobs (Queue)

```php
SendReservationConfirmationEmail::class   // do gościa po rezerwacji
SendReservationConfirmationSms::class     // SMS do gościa po rezerwacji
SendRestaurantNotificationEmail::class    // do restauracji o nowej rezerwacji
SendReservationCancelledEmail::class      // do gościa po anulowaniu
SendReservationReminderEmail::class       // przypomnienie 24h przed (Scheduler)
```

Wszystkie joby na kolejce `notifications`, retry: 3, backoff: 60s.

---

## Scheduler (app/Console/Kernel.php)

```php
// Codziennie o 10:00 – wysyłaj przypomnienia dla rezerwacji jutrzejszych
$schedule->job(new SendDailyReminders)->dailyAt('10:00');

// Co godzinę – oznaczaj jako no_show rezerwacje przeterminowane o >1h
$schedule->job(new MarkNoShowReservations)->hourly();
```

---

## Widoki (Inertia/Vue)

### Strony publiczne
```
Pages/Booking/Show.vue       – główna strona widgetu
Pages/Booking/Confirmed.vue  – potwierdzenie rezerwacji
Pages/Booking/Cancel.vue     – strona anulowania z tokenem
```

### Panel (auth)
```
Pages/Dashboard/Index.vue
Pages/Reservations/Index.vue   – lista z filtrami, tabela, zmiana statusu
Pages/Reservations/Create.vue  – ręczne dodawanie rezerwacji
Pages/Reservations/Edit.vue
Pages/Tables/Index.vue         – lista stolików z CRUD
Pages/OpeningHours/Index.vue   – formularz 7 dni
Pages/BlockedPeriods/Index.vue
Pages/Settings/Index.vue       – profil restauracji
Pages/Widget/Index.vue         – instrukcja osadzenia widgetu
Pages/Onboarding/Index.vue     – onboarding nowego użytkownika
```

### Layouts
```
Layouts/AppLayout.vue    – główny layout panelu (sidebar/topbar + slot)
Layouts/GuestLayout.vue  – layout dla stron publicznych (widget, auth)
```

---

## Widget – osadzenie na stronie restauracji

Restauracja otrzymuje kod do osadzenia na swojej stronie:

```html
<!-- RestaurantBook Widget -->
<div id="restaurantbook-widget"></div>
<script src="https://app.restaurantbook.pl/widget.js" 
        data-restaurant="nazwa-slug">
</script>
```

Alternatywnie – bezpośredni link do pełnej strony rezerwacji:
```
https://app.restaurantbook.pl/book/nazwa-slug
```

Widget powinien być responsywny, działać na mobile. Minimalna szerokość: 320px.

---

## Walidacja formularza rezerwacji (publiczny widget)

```php
// BookingRequest
'date'        => 'required|date|after_or_equal:today',
'time'        => 'required|date_format:H:i',
'party_size'  => 'required|integer|min:1|max:{restaurant.max_party_size}',
'guest_name'  => 'required|string|max:100',
'guest_email' => 'required|email',
'guest_phone' => 'required|string|regex:/^[0-9\s\+\-]{9,15}$/',
'notes'       => 'nullable|string|max:500',
```

Dodatkowo w serwisie: sprawdzenie dostępności (AvailabilityService).

---

## Emails – treść i szablony

Wszystkie emaile w formacie Laravel Mailables, szablon Markdown.

### `ReservationConfirmed` (do gościa)
- Temat: "Potwierdzenie rezerwacji w {restaurant.name}"
- Treść: data, godzina, liczba osób, nazwa restauracji, adres
- Link do anulowania: `/book/{slug}/cancel/{token}`

### `ReservationCancelled` (do gościa)
- Temat: "Rezerwacja anulowana – {restaurant.name}"
- Treść: potwierdzenie anulowania, zaproszenie do ponownej rezerwacji

### `ReservationReminder` (do gościa, 24h przed)
- Temat: "Przypomnienie: rezerwacja jutro w {restaurant.name}"
- Treść: szczegóły rezerwacji, link do anulowania

### `NewReservationNotification` (do restauracji)
- Temat: "Nowa rezerwacja: {guest_name}, {date} {time}"
- Treść: wszystkie dane gościa, liczba osób, notatka

---

## SMS – treść

Używaj SMSAPI.pl. Wiadomości krótkie, max 160 znaków.

```
Potwierdzenie: {restaurant.name}, {date} o {time}, 
{party_size} os. Anuluj: {cancellation_url} 
```

---

## Middleware

```php
// has-restaurant
// Sprawdza czy auth user ma przypisaną restaurację (restaurants.user_id = auth()->id())
// Jeśli nie – redirect do /onboarding
```

---

## Polityka dostępu (Gates/Policies)

```php
// ReservationPolicy
// view, create, update, delete – tylko właściciel restauracji której dotyczy rezerwacja

// TablePolicy, OpeningHourPolicy, BlockedPeriodPolicy – analogicznie
```

---

## Obsługa błędów

- Brak dostępności przy składaniu rezerwacji → błąd walidacji z komunikatem po polsku
- Wygasły/nieprawidłowy token anulowania → strona 404 z przyjaznym komunikatem
- Restauracja nieaktywna (`is_active = false`) → strona z komunikatem "Rezerwacje tymczasowo niedostępne"
- Rate limiting na publicznym endpoincie `/book/{slug}` → 10 requestów/minutę per IP

---

## Testy

Pisz testy dla:
- `AvailabilityService` – unit testy dla algorytmu dostępności (edge cases: pełny dzień, ostatni slot, blocked_period nakładający się częściowo)
- `ReservationService` – feature testy tworzenia i anulowania rezerwacji
- `BookingController` – feature testy całego flow rezerwacji (HTTP tests)
- Walidacja formularzy

```bash
php artisan test
php artisan test --filter AvailabilityServiceTest
```

---

## Zmienne środowiskowe (.env)

```env
APP_NAME=RestaurantBook
APP_URL=https://app.restaurantbook.pl

DB_DATABASE=restaurantbook

MAIL_MAILER=mailgun
MAILGUN_DOMAIN=
MAILGUN_SECRET=

SMSAPI_TOKEN=

PUSHER_APP_ID=
PUSHER_APP_KEY=
PUSHER_APP_SECRET=
PUSHER_APP_CLUSTER=eu

STRIPE_KEY=
STRIPE_SECRET=
```

---

## Konwencje kodu

- Nazwy klas, metod, zmiennych: angielski
- Komentarze, komunikaty błędów dla użytkownika: polski
- Każdy Model ma `$fillable` (nie używaj `$guarded = []`)
- Każdy zasób REST ma dedykowany FormRequest
- Logika biznesowa WYŁĄCZNIE w serwisach – kontrolery tylko przyjmują request i delegują
- Używaj Carbon dla wszystkich operacji na datach
- Timestamps w UTC w bazie, konwersja do `Europe/Warsaw` przy wyświetlaniu

---

## Fazy rozwoju

### MVP (obecna faza)
Wszystko opisane w tym dokumencie, w tym REST API (Sanctum) gotowe pod przyszłą aplikację mobilną.

### v2
- Interaktywna mapa stolików (drag & drop w panelu, widok dla gościa)
- Real-time aktualizacje widgetu (Laravel Echo + Pusher)
- Integracja z polskimi systemami POS (POSbistro, Dotykacka)
- Statystyki i raporty (obłożenie, popularne godziny, no-show rate)
- Wiele lokalizacji per konto

### v3
- Aplikacja mobilna (React Native lub Capacitor) – korzysta z API v1
- Automatyczne potwierdzenia przez WhatsApp
- System opinii po wizycie
- Marketplace / katalog restauracji
