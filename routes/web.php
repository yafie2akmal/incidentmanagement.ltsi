<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IncidentController;
use App\Http\Controllers\KnownErrorController; // <-- Jangan lupa import Controller ini
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| PUBLIC AREA
|--------------------------------------------------------------------------
*/
Route::get('/', [DashboardController::class, 'public'])->name('home');
Route::get('/dashboard', [DashboardController::class, 'public'])->name('dashboard');

Route::get('/admin/login', [AuthController::class, 'loginForm']);
Route::post('/admin/login', [AuthController::class, 'login']);

Route::get('/login', fn () => redirect('/admin/login'))->name('login');

/*
|--------------------------------------------------------------------------
| PROTECTED ADMIN AREA
|--------------------------------------------------------------------------
*/
// TAMBAHAN: Menyisipkan 'prevent-back' ke dalam middleware group
Route::middleware(['auth', 'admin', 'prevent-back'])->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);

    // Route untuk Export PDF (Wajib diletakkan di atas resource)
    Route::get('/incidents/export-pdf', [IncidentController::class, 'exportPdf'])->name('incidents.exportPdf');

    // Route untuk modul Incident Management
    Route::resource('incidents', IncidentController::class);

    // Route untuk modul Known Error Database (KEDB)
    Route::resource('known-errors', KnownErrorController::class);
});