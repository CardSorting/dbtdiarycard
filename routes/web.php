<?php

use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Authentication Routes
Auth::routes();

// Plans routes
Route::get('/plans/{type?}', [App\Http\Controllers\PlansController::class, 'index'])
    ->where('type', 'client|therapist|organization|all')
    ->name('plans.index');

// Custom registration route to handle role parameter
Route::get('/register/{role?}', [RegisterController::class, 'showRegistrationForm'])
    ->where('role', 'client|therapist|organization_admin')
    ->middleware('guest')
    ->name('register.with.role');

// Dashboard Routes
Route::middleware(['auth'])->group(function () {
    // Main dashboard route - will redirect to the appropriate dashboard based on the user's role
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // WORTH Monitoring Dashboard
    Route::get('/dashboard/worth-monitoring', [DashboardController::class, 'worthMonitoring'])
        ->name('dashboard.worth-monitoring');
        
    // Risk Monitoring Dashboard
    Route::get('/dashboard/risk-monitoring', [DashboardController::class, 'riskMonitoring'])
        ->name('dashboard.risk-monitoring');
});
