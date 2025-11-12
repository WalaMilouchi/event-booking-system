<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PaymentController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Ici se trouvent toutes les routes de ton API.
| Les routes publiques sont accessibles sans authentification,
| et celles dans le groupe "auth:sanctum" nécessitent un token valide.
|
*/

// 🔓 Routes publiques (auth)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// 🔐 Routes protégées (nécessitent authentification)
Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    // Events CRUD
    Route::apiResource('events', EventController::class);

    // Tickets CRUD
    Route::apiResource('tickets', TicketController::class);

    // Bookings CRUD
    Route::apiResource('bookings', BookingController::class);

    // Payments CRUD
    Route::apiResource('payments', PaymentController::class);
});
