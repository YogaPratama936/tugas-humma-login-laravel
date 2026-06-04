<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Halaman utama otomatis dialihkan ke halaman login
Route::get('/', function () {
    return redirect('/login');
});

// Jalur URL untuk pengguna yang BELUM login (Guest)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister']);
    Route::post('/register', [AuthController::class, 'register']);
});

// Jalur URL yang diproteksi (Wajib Login via Middleware 'cek.session')
Route::middleware('cek.session')->group(function () {
    
    // Halaman Utama/Dashboard Rumah Sakit
    Route::get('/dashboard', function () {
        return view('hospital.dashboard');
    });

    // Proses Keluar Aplikasi (Logout)
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});