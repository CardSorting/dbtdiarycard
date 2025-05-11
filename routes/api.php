<?php

use App\Http\Controllers\Api\V1\DiaryCardController;
use App\Http\Controllers\Api\V1\OrganizationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// API V1 Routes
Route::prefix('v1')->group(function () {

    // Time Clock Routes
    Route::prefix('time-clock')->middleware('auth:sanctum')->group(function () {
        Route::get('/status', [App\Http\Controllers\Api\V1\TimeClockController::class, 'status']);
        Route::post('/clock-in', [App\Http\Controllers\Api\V1\TimeClockController::class, 'clockIn']);
        Route::post('/clock-out', [App\Http\Controllers\Api\V1\TimeClockController::class, 'clockOut']);
        Route::post('/break/start', [App\Http\Controllers\Api\V1\TimeClockController::class, 'startBreak']);
        Route::post('/break/end', [App\Http\Controllers\Api\V1\TimeClockController::class, 'endBreak']);
        Route::post('/approve', [App\Http\Controllers\Api\V1\TimeClockController::class, 'approveTimeEntry']);
        Route::post('/reject', [App\Http\Controllers\Api\V1\TimeClockController::class, 'rejectTimeEntry']);
        Route::get('/entries', [App\Http\Controllers\Api\V1\TimeClockController::class, 'getTimeEntries']);
    });
    
    // Diary Card Routes
    Route::prefix('diary-cards')->group(function () {
        Route::get('/', [DiaryCardController::class, 'index']);
        Route::post('/', [DiaryCardController::class, 'store']);
        Route::get('/by-client-week', [DiaryCardController::class, 'getByClientAndWeek']);
        Route::get('/{id}', [DiaryCardController::class, 'show']);
    });
    
    // Organization Routes
    Route::prefix('organizations')->group(function () {
        Route::post('/', [OrganizationController::class, 'store']);
        Route::get('/{id}', [OrganizationController::class, 'show']);
        Route::get('/{id}/therapists', [OrganizationController::class, 'getTherapists']);
        Route::get('/{id}/clients', [OrganizationController::class, 'getClients']);
        Route::post('/admins', [OrganizationController::class, 'createAdmin']);
        Route::post('/assign-therapist', [OrganizationController::class, 'assignTherapist']);
    });
    
    // Risk Monitoring Routes
    Route::prefix('risk-monitoring')->middleware('auth:sanctum')->group(function () {
        Route::get('/clients/{clientId}/assessments', [App\Http\Controllers\Api\V1\RiskMonitoringController::class, 'getClientRiskAssessments']);
        Route::get('/clients/{clientId}/latest-assessments', [App\Http\Controllers\Api\V1\RiskMonitoringController::class, 'getClientLatestRiskAssessments']);
        Route::get('/clients/high-risk', [App\Http\Controllers\Api\V1\RiskMonitoringController::class, 'getHighRiskClients']);
        Route::get('/assessments/critical', [App\Http\Controllers\Api\V1\RiskMonitoringController::class, 'getCriticalRiskAssessments']);
        Route::patch('/assessments/{assessmentId}/level', [App\Http\Controllers\Api\V1\RiskMonitoringController::class, 'updateRiskLevel']);
        Route::post('/assess-diary-card', [App\Http\Controllers\Api\V1\RiskMonitoringController::class, 'assessRiskFromDiaryCard']);
        Route::get('/clients/{clientId}/trend', [App\Http\Controllers\Api\V1\RiskMonitoringController::class, 'getRiskTrend']);
    });
    
    // Risk Dashboard Routes
    Route::prefix('dashboard/risk')->middleware('auth:sanctum')->group(function () {
        Route::get('/', [App\Http\Controllers\Api\V1\RiskDashboardController::class, 'getDashboard']);
        Route::get('/high-risk-clients', [App\Http\Controllers\Api\V1\RiskDashboardController::class, 'getHighRiskClients']);
        Route::get('/critical-assessments', [App\Http\Controllers\Api\V1\RiskDashboardController::class, 'getCriticalRiskAssessments']);
        Route::get('/recent-alerts', [App\Http\Controllers\Api\V1\RiskDashboardController::class, 'getRecentAlerts']);
        Route::get('/distribution', [App\Http\Controllers\Api\V1\RiskDashboardController::class, 'getRiskDistribution']);
        Route::get('/trends', [App\Http\Controllers\Api\V1\RiskDashboardController::class, 'getRiskTrends']);
    });
    
    // Progress Analysis Dashboard Routes
    Route::prefix('progress-dashboard')->middleware('auth:sanctum')->group(function () {
        Route::get('/', [App\Http\Controllers\Api\V1\ProgressAnalysisDashboardController::class, 'getDashboardData']);
        Route::get('/filter-options', [App\Http\Controllers\Api\V1\ProgressAnalysisDashboardController::class, 'getFilterOptions']);
    });
    
    // Class and Attendance Routes
    Route::prefix('classes')->middleware('auth:sanctum')->group(function () {
        // Class Schedule Management
        Route::post('/schedules', [App\Http\Controllers\Api\V1\ClassAttendanceController::class, 'createClassSchedule']);
        Route::get('/by-gender', [App\Http\Controllers\Api\V1\ClassAttendanceController::class, 'getClassesByGender']);
        
        // Attendance Recording
        Route::post('/attendance', [App\Http\Controllers\Api\V1\ClassAttendanceController::class, 'recordAttendance']);
    });
});
