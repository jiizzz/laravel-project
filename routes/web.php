<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Beranda;
use App\Http\Controllers\Datadiri;
use App\Http\Controllers\Kontak;
use App\Http\Controllers\AktivitasController;
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;

// ROUTE UTAMA: Semua User yang Sudah Login (Bukan Admin Saja)
Route::middleware(['auth'])->group(function () {
    Route::get('/', [Beranda::class, 'index'])->name('beranda');
    Route::get('/datadiri', [Datadiri::class, 'index'])->name('datadiri');
    Route::get('/aktivitas', [AktivitasController::class, 'index'])->name('aktivitas.index');
    Route::get('/aktivitas/{id}', [AktivitasController::class, 'show'])->name('aktivitas.show');
    Route::get('/kontak', [Kontak::class, 'index'])->name('kontak');
    Route::post('/kontak/kirim', [Kontak::class, 'kirim'])->name('kontak.kirim');
});

// AKSES HANYA ADMIN: Tambah/Edit/Hapus Aktivitas
Route::middleware(['auth', 'is_admin'])->group(function () {
    Route::get('/aktivitas/create', [AktivitasController::class, 'create'])->name('aktivitas.create');
    Route::post('/aktivitas', [AktivitasController::class, 'store'])->name('aktivitas.store');
    Route::get('/aktivitas/{id}/edit', [AktivitasController::class, 'edit'])->name('aktivitas.edit');
    Route::put('/aktivitas/{id}', [AktivitasController::class, 'update'])->name('aktivitas.update');
    Route::delete('/aktivitas/{id}', [AktivitasController::class, 'destroy'])->name('aktivitas.destroy');
});

// Admin Login/Logout Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::middleware(['auth', 'is_admin'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('users', UserController::class)->names([
            'index' => 'users.index',
            'create' => 'users.create',
            'store' => 'users.store',
            'edit' => 'users.edit',
            'update' => 'users.update',
            'destroy' => 'users.destroy',
        ]);
    });
});

// FORM LOGIN, PROSES LOGIN, LOGOUT (utama, bukan admin panel)
use Illuminate\Support\Facades\Auth;
Route::get('/login', function () {
    return view('auth.login');
})->name('login');
Route::post('/login', function (\Illuminate\Http\Request $request) {
    $credentials = $request->only('email', 'password');
    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        return redirect()->intended('/');
    }
    return back()->withErrors([
        'email' => 'Login gagal. Cek kembali email dan password.',
    ]);
});
Route::post('/logout', function (\Illuminate\Http\Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/login');
})->name('logout');