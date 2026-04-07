<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\BlockedPeriodController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GoogleIntegrationController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\OnboardingController;
use App\Http\Controllers\OpeningHourController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\RestaurantController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\TableController;
use App\Http\Controllers\WidgetController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

// === PUBLIC – widget rezerwacji (bez auth) ===
Route::prefix('book/{restaurant:slug}')->name('booking.')->middleware('throttle:10,1')->group(function () {
    Route::get('/', [BookingController::class, 'show'])->name('show');
    Route::get('/slots', [BookingController::class, 'slots'])->name('slots');
    Route::post('/', [BookingController::class, 'store'])->name('store');
    Route::get('/cancel/{token}', [BookingController::class, 'cancel'])->name('cancel');
    Route::post('/cancel/{token}', [BookingController::class, 'confirmCancel'])->name('confirm-cancel');
    Route::get('/confirmed', [BookingController::class, 'confirmed'])->name('confirmed');
    Route::get('/reconfirm/{token}', [BookingController::class, 'reconfirm'])->name('reconfirm');
});

// === AUTH – panel restauracji ===
Route::middleware(['auth', 'verified'])->group(function () {

    // Profil użytkownika (Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Onboarding
    Route::get('/onboarding', [OnboardingController::class, 'show'])->name('onboarding');
    Route::post('/onboarding', [OnboardingController::class, 'store']);

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/poll/reservations', [DashboardController::class, 'pollNewReservations'])->name('poll.reservations');

    // Wszystkie poniższe wymagają istnienia restauracji
    Route::middleware(['has-restaurant'])->group(function () {

        // Rezerwacje
        Route::get('reservations', [ReservationController::class, 'index'])->name('reservations.index')->middleware('can-do:reservations.view');
        Route::get('reservations/create', [ReservationController::class, 'create'])->name('reservations.create')->middleware('can-do:reservations.create');
        Route::post('reservations', [ReservationController::class, 'store'])->name('reservations.store')->middleware('can-do:reservations.create');
        Route::get('reservations/{reservation}', [ReservationController::class, 'show'])->name('reservations.show')->middleware('can-do:reservations.view');
        Route::get('reservations/{reservation}/edit', [ReservationController::class, 'edit'])->name('reservations.edit')->middleware('can-do:reservations.update');
        Route::put('reservations/{reservation}', [ReservationController::class, 'update'])->name('reservations.update')->middleware('can-do:reservations.update');
        Route::delete('reservations/{reservation}', [ReservationController::class, 'destroy'])->name('reservations.destroy')->middleware('can-do:reservations.delete');
        Route::patch('reservations/{reservation}/status', [ReservationController::class, 'updateStatus'])->name('reservations.update-status')->middleware('can-do:reservations.change_status');

        // Goście
        Route::get('guests', [GuestController::class, 'index'])->name('guests.index')->middleware('can-do:guests.view');
        Route::get('guests/{guest}', [GuestController::class, 'show'])->name('guests.show')->middleware('can-do:guests.view');
        Route::put('guests/{guest}', [GuestController::class, 'update'])->name('guests.update')->middleware('can-do:guests.manage');

        // Stoliki
        Route::get('tables', [TableController::class, 'index'])->name('tables.index')->middleware('can-do:tables.view');
        Route::get('tables/create', [TableController::class, 'create'])->name('tables.create')->middleware('can-do:tables.create');
        Route::post('tables', [TableController::class, 'store'])->name('tables.store')->middleware('can-do:tables.create');
        Route::get('tables/{table}/edit', [TableController::class, 'edit'])->name('tables.edit')->middleware('can-do:tables.update');
        Route::put('tables/{table}', [TableController::class, 'update'])->name('tables.update')->middleware('can-do:tables.update');
        Route::delete('tables/{table}', [TableController::class, 'destroy'])->name('tables.destroy')->middleware('can-do:tables.delete');

        // Godziny otwarcia
        Route::get('opening-hours', [OpeningHourController::class, 'index'])->name('opening-hours.index')->middleware('can-do:opening_hours.view');
        Route::put('opening-hours', [OpeningHourController::class, 'update'])->name('opening-hours.update')->middleware('can-do:opening_hours.update');

        // Zablokowane okresy
        Route::get('blocked-periods', [BlockedPeriodController::class, 'index'])->name('blocked-periods.index')->middleware('can-do:blocked_periods.view');
        Route::get('blocked-periods/create', [BlockedPeriodController::class, 'create'])->name('blocked-periods.create')->middleware('can-do:blocked_periods.create');
        Route::post('blocked-periods', [BlockedPeriodController::class, 'store'])->name('blocked-periods.store')->middleware('can-do:blocked_periods.create');
        Route::get('blocked-periods/{blocked_period}/edit', [BlockedPeriodController::class, 'edit'])->name('blocked-periods.edit')->middleware('can-do:blocked_periods.update');
        Route::put('blocked-periods/{blocked_period}', [BlockedPeriodController::class, 'update'])->name('blocked-periods.update')->middleware('can-do:blocked_periods.update');
        Route::delete('blocked-periods/{blocked_period}', [BlockedPeriodController::class, 'destroy'])->name('blocked-periods.destroy')->middleware('can-do:blocked_periods.delete');

        // Ustawienia restauracji
        Route::get('settings', [RestaurantController::class, 'edit'])->name('settings')->middleware('can-do:settings.view');
        Route::put('settings', [RestaurantController::class, 'update'])->middleware('can-do:settings.update');
        Route::post('settings/logo', [RestaurantController::class, 'uploadLogo'])->middleware('can-do:settings.update');

        // Personel
        Route::middleware('can-do:staff.manage')->group(function () {
            Route::get('staff', [StaffController::class, 'index'])->name('staff.index');
            Route::get('staff/create', [StaffController::class, 'create'])->name('staff.create');
            Route::post('staff', [StaffController::class, 'store'])->name('staff.store');
            Route::get('staff/{user}/edit', [StaffController::class, 'edit'])->name('staff.edit');
            Route::put('staff/{user}', [StaffController::class, 'update'])->name('staff.update');
            Route::delete('staff/{user}', [StaffController::class, 'destroy'])->name('staff.destroy');
        });

        // Subskrypcja
        Route::get('subscription', [SubscriptionController::class, 'index'])->name('subscription')->middleware('can-do:subscription.view');
        Route::post('subscription/cancel', [SubscriptionController::class, 'cancel'])->name('subscription.cancel')->middleware('can-do:subscription.manage');
        Route::post('subscription/reactivate', [SubscriptionController::class, 'reactivate'])->name('subscription.reactivate')->middleware('can-do:subscription.manage');

        // Widget
        Route::get('widget', [WidgetController::class, 'index'])->name('widget')->middleware('can-do:widget.view');

        // Google Integration
        Route::get('google-integration', [GoogleIntegrationController::class, 'index'])->name('google-integration')->middleware('can-do:settings.view');
    });
});

// === ADMIN – panel super admina ===
Route::middleware(['auth', 'verified', 'is-super-admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::resource('restaurants', Admin\RestaurantController::class)
        ->only(['index', 'create', 'store', 'show', 'edit', 'update', 'destroy'])
        ->scoped(['restaurant' => 'id']);
    Route::patch('restaurants/{restaurant:id}/toggle-active', [Admin\RestaurantController::class, 'toggleActive'])->name('restaurants.toggle-active');
    Route::post('restaurants/{restaurant:id}/assign-plan', [Admin\RestaurantController::class, 'assignPlan'])->name('restaurants.assign-plan');
    Route::delete('restaurants/{restaurant:id}/remove-plan', [Admin\RestaurantController::class, 'removePlan'])->name('restaurants.remove-plan');
    Route::post('restaurants/{restaurant:id}/cancel-plan', [Admin\RestaurantController::class, 'cancelPlan'])->name('restaurants.cancel-plan');

    Route::get('users', [Admin\UserController::class, 'index'])->name('users.index');
    Route::get('users/create', [Admin\UserController::class, 'create'])->name('users.create');
    Route::post('users', [Admin\UserController::class, 'store'])->name('users.store');
    Route::get('users/{user}', [Admin\UserController::class, 'show'])->name('users.show');
    Route::get('users/{user}/edit', [Admin\UserController::class, 'edit'])->name('users.edit');
    Route::put('users/{user}', [Admin\UserController::class, 'update'])->name('users.update');
    Route::patch('users/{user}/toggle-block', [Admin\UserController::class, 'toggleBlock'])->name('users.toggle-block');

    Route::resource('roles', Admin\RoleController::class)->except(['show']);

    Route::resource('plans', Admin\PlanController::class);

    Route::resource('subscriptions', Admin\SubscriptionController::class)->only(['index', 'show', 'update']);

    Route::resource('invoices', Admin\InvoiceController::class)->only(['index', 'show', 'update', 'destroy']);

    Route::get('reservations', [Admin\ReservationController::class, 'index'])->name('reservations.index');

    // Impersonacja restauracji
    Route::post('impersonate/stop', [Admin\ImpersonateController::class, 'stop'])->name('impersonate.stop');
    Route::post('impersonate/{restaurant:id}', [Admin\ImpersonateController::class, 'start'])->name('impersonate.start');
});

require __DIR__.'/auth.php';
