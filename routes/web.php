<?php

use App\Http\Controllers\Auth\MahasiswaAuthController;
use App\Http\Controllers\KrsController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::guard('mahasiswa')->check()
        ? redirect()->route('krs.index')
        : view('auth.login');
});

Route::get('/login', [MahasiswaAuthController::class, 'create'])->name('login');
Route::post('/login', [MahasiswaAuthController::class, 'store'])
    ->middleware(['guest:mahasiswa', 'throttle:5,1'])
    ->name('login.store');

Route::middleware('auth:mahasiswa')->group(function () {
    Route::get('/krs', [KrsController::class, 'index'])->name('krs.index');
    Route::get('/krs/availability', [KrsController::class, 'availability'])->name('krs.availability');
    Route::post('/krs', [KrsController::class, 'store'])->name('krs.store');
    Route::post('/logout', [MahasiswaAuthController::class, 'destroy'])->name('logout');
});
