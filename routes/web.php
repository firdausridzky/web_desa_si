<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AkunController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\SuratController; 
use App\Http\Controllers\PengaduanController; 

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/daftar', [AuthController::class, 'showRegister'])
        ->name('register');
    Route::post('/daftar', [AuthController::class, 'register']);

    // Login menggunakan Google
    Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])
        ->name('login.google');
    // Callback dari Google
    Route::get('/auth/google/callback',
        [GoogleAuthController::class, 'callback'])->name('google.callback');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')->name('logout');

Route::prefix('admin')->name('admin.')
    ->middleware(['auth', 'role:admin|staff'])
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/surat', [SuratController::class, 'index'])
            ->name('surat.index');

        Route::get('/pengaduan', [PengaduanController::class, 'index'])
            ->name('pengaduan.index');
    });

Route::get('/akun', [AkunController::class, 'index'])
    ->middleware('auth')->name('akun');
