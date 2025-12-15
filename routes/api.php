<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\TicketController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Booking routes (authenticated - using web middleware for session auth)
Route::middleware(['auth:web'])->group(function () {
    Route::post('/bookings', [BookingController::class, 'store'])->name('api.bookings.store');
    Route::get('/bookings/{transactionCode}', [BookingController::class, 'show'])->name('api.bookings.show');
});

// Payment notification (public, but should be secured in production)
Route::post('/payment/notification', [BookingController::class, 'paymentNotification'])->name('api.payment.notification');

// Ticket validation routes (authenticated - for petugas/admin)
Route::middleware(['auth:web'])->group(function () {
    Route::post('/tickets/validate', [TicketController::class, 'validateTicket'])->name('api.tickets.validate');
    Route::get('/tickets/{ticketCode}', [TicketController::class, 'show'])->name('api.tickets.show');
});
