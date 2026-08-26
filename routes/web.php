<?php

use App\Http\Controllers\AdminReservationController;
use App\Http\Controllers\KeyTrackingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReservationController;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Support\Facades\Route;

// Public or Authenticated Live Key Tracker ("Onde está a Chave Agora?")
Route::get('/', [KeyTrackingController::class, 'index'])->name('home');
Route::get('/onde-esta-a-chave', [KeyTrackingController::class, 'index'])->name('key-tracker.index');
Route::get('/api/live-status', [KeyTrackingController::class, 'liveStatus'])->name('key-tracker.api');

// General Schedule Grid (Rooms x 9 Time Slots)
Route::get('/grade-reservas', [ReservationController::class, 'index'])->name('reservations.index');

// Authenticated Teacher & User Routes
Route::middleware('auth')->group(function () {
    // Teacher Booking & Reservations
    Route::get('/minhas-reservas', [ReservationController::class, 'myReservations'])->name('reservations.my');
    Route::post('/reservas', [ReservationController::class, 'store'])->name('reservations.store');
    Route::post('/reservas/{id}/cancelar', [ReservationController::class, 'cancel'])->name('reservations.cancel');

    // Profile Management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Vice-Diretoria / Admin Portaria Control Panel
    Route::middleware(AdminMiddleware::class)->prefix('admin')->name('admin.')->group(function () {
        Route::get('/painel-portaria', [AdminReservationController::class, 'index'])->name('control');
        Route::post('/reservas/{id}/aprovar', [AdminReservationController::class, 'approve'])->name('reservations.approve');
        Route::post('/reservas/{id}/recusar', [AdminReservationController::class, 'reject'])->name('reservations.reject');
        Route::post('/reservas/{id}/entregar', [AdminReservationController::class, 'pickup'])->name('reservations.pickup');
        Route::post('/reservas/{id}/receber', [AdminReservationController::class, 'returnKey'])->name('reservations.return');
        Route::post('/retirada-rapida', [AdminReservationController::class, 'quickPickup'])->name('reservations.quick-pickup');
    });
});

require __DIR__.'/auth.php';
