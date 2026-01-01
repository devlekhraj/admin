<?php

declare(strict_types=1);

use App\Interfaces\Http\Auth\Controllers\LoginController;
use App\Interfaces\Http\Auth\Controllers\LogoutController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    Route::post('/logout', [LogoutController::class, 'logout'])->name('logout');
});
