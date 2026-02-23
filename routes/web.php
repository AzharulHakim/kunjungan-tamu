<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\AdminController;

Route::redirect('/', '/guest/step1');

Route::prefix('guest')->name('guest.')->group(function () {
    Route::get('/step1', [GuestController::class, 'step1'])->name('step1');
    Route::post('/step1', [GuestController::class, 'postStep1'])->name('postStep1');
    Route::get('/step2', [GuestController::class, 'step2'])->name('step2');
    Route::post('/step2', [GuestController::class, 'postStep2'])->name('postStep2');
    Route::get('/step3', [GuestController::class, 'step3'])->name('step3');
    Route::post('/store', [GuestController::class, 'store'])->name('store');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminController::class, 'login'])->name('login');
    Route::post('/login', [AdminController::class, 'authenticate'])->name('authenticate');
    Route::post('/logout', [AdminController::class, 'logout'])->name('logout');

    Route::middleware('auth')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::delete('/guests/{id}', [AdminController::class, 'destroy'])->name('guests.destroy');
        Route::post('/guests/delete-range', [AdminController::class, 'destroyDateRange'])->name('guests.destroyDateRange');
        Route::post('/guests/export', [AdminController::class, 'export'])->name('guests.export');

        // Profile & Admin Management Routes
        Route::get('/profile', [AdminController::class, 'profile'])->name('profile');
        Route::put('/profile/password', [AdminController::class, 'updatePassword'])->name('updatePassword');
        Route::post('/profile/store', [AdminController::class, 'storeAdmin'])->name('storeAdmin');
        Route::put('/profile/{user}/reset-password', [AdminController::class, 'resetAdminPassword'])->name('resetAdminPassword');
        Route::delete('/profile/{user}', [AdminController::class, 'deleteAdmin'])->name('deleteAdmin');
    });
});
