<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Beranda;
use App\Http\Controllers\Datadiri;
use App\Http\Controllers\Kontak;
use App\Http\Controllers\AktivitasController;
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;

Route::get('/', [Beranda::class, 'index'])->name('beranda');

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::middleware(['auth', 'is_admin'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    });
});

Route::get('/datadiri', [Datadiri::class, 'index'])->name('datadiri');
Route::resource('aktivitas', AktivitasController::class);
Route::get('/kontak', [Kontak::class, 'index'])->name('kontak');
Route::post('/kontak/kirim', [Kontak::class, 'kirim'])->name('kontak.kirim');
