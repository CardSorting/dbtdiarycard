<?php

use App\Http\Controllers\Web\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Dashboard Routes
Route::middleware(['auth'])->group(function () {
    // Main dashboard route - will redirect to the appropriate dashboard based on the user's role
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});
