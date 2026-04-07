<?php

use App\Http\Controllers\Api;
use Illuminate\Support\Facades\Route;

// === API v1 ===
Route::prefix('v1')->name('api.')->group(function () {

    // Auth
    Route::post('/auth/login', [Api\AuthController::class, 'login']);
    Route::post('/auth/register', [Api\AuthController::class, 'register']);

    // Public – rezerwacja gościa
    Route::prefix('book/{restaurant:slug}')->middleware('throttle:10,1')->group(function () {
        Route::get('/', [Api\BookingController::class, 'show']);
        Route::get('/slots', [Api\BookingController::class, 'slots']);
        Route::post('/', [Api\BookingController::class, 'store']);
        Route::post('/cancel/{token}', [Api\BookingController::class, 'cancel']);
    });

    // Authenticated endpoints
    Route::middleware('auth:sanctum')->group(function () {

        Route::post('/auth/logout', [Api\AuthController::class, 'logout']);
        Route::get('/auth/user', [Api\AuthController::class, 'user']);

        // Panel właściciela – wymaga restauracji
        Route::middleware('has-restaurant')->group(function () {

            // Dashboard
            Route::get('/dashboard', [Api\DashboardController::class, 'index']);

            // Restauracja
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
    });
});
