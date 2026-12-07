<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\BookingController;
use Illuminate\Support\Facades\Route;

// Редирект с главной на дашборд (или логин, если не авторизован)
Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware(['auth'])->group(function () {
    // Главная страница со статистикой
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Бронирования и Гости доступны всем авторизованным
    Route::resource('bookings', BookingController::class);
    Route::resource('guests', GuestController::class)->except(['destroy']);
    Route::get('/check-in', [BookingController::class, 'checkInList'])->name('check-in.index');
    Route::post('/check-in/{booking}', [BookingController::class, 'processCheckIn'])->name('check-in.process');
    Route::post('/check-out/{booking}', [BookingController::class, 'processCheckOut'])->name('check-out.process');
        Route::get('/reports', [DashboardController::class, 'reports'])->name('reports.index');

    // Номера - только для администратора
    Route::middleware('admin')->group(function () {
        Route::resource('rooms', RoomController::class);
        Route::delete('/guests/{guest}', [GuestController::class, 'destroy'])->name('guests.destroy');
    });
});

require __DIR__.'/auth.php';