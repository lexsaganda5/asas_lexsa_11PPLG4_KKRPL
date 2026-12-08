<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

// Halaman Login
Route::get('/', [AuthController::class, 'showLoginForm'])->name('login');
Route::get('/login', [AuthController::class, 'showLoginForm']);
Route::post('/login', [AuthController::class, 'login'])->name('proses_login');

// Halaman setelah login
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/guru', [DashboardController::class, 'guru'])
        ->name('guru');

    Route::get('/about', [DashboardController::class, 'about'])
        ->name('about');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});