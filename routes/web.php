<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IncidentController;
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
Route::middleware(['auth', 'admin'])->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);

    Route::resource('incidents', IncidentController::class);
});
