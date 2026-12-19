<?php

declare(strict_types=1);

use App\Modules\Analytics\BusinessAnalytics\Controllers\BusinessAnalyticsController;
use App\Modules\Analytics\ClinicalAnalytics\Controllers\ClinicalAnalyticsController;
use App\Modules\Analytics\Dashboards\Controllers\DashboardController;
use App\Modules\Analytics\Dashboards\Controllers\WorkspaceDashboardController;
use App\Modules\Analytics\OperationalAnalytics\Controllers\OperationalAnalyticsController;
use App\Modules\Analytics\PopulationHealth\Controllers\PopulationHealthController;
use App\Modules\Analytics\Reporting\Controllers\AnalyticsReportRunController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:web', 'account.active', 'throttle:api', 'transactional'])->whereUuid('id')->group(function (): void {
    Route::get('/dashboards/workspace', WorkspaceDashboardController::class);
});

// Dashboards and analytics projections: read only, computed when asked.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])->whereUuid('id')->group(function (): void {
    Route::get('/dashboards/patient', [DashboardController::class, 'patient']);
    Route::get('/dashboards/admin', [DashboardController::class, 'admin']);
    Route::get('/analytics/business-analytics', [BusinessAnalyticsController::class, 'index']);
    Route::get('/analytics/business-analytics/{id}', [BusinessAnalyticsController::class, 'show']);
    Route::get('/analytics/clinical-analytics', [ClinicalAnalyticsController::class, 'index']);
    Route::get('/analytics/clinical-analytics/{id}', [ClinicalAnalyticsController::class, 'show']);
    Route::get('/analytics/operational-analytics', [OperationalAnalyticsController::class, 'index']);
    Route::get('/analytics/operational-analytics/{id}', [OperationalAnalyticsController::class, 'show']);
    Route::get('/analytics/population-health', [PopulationHealthController::class, 'index']);
    Route::get('/analytics/population-health/{id}', [PopulationHealthController::class, 'show']);
});

// Reporting: reporting.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('analytics/reporting')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [AnalyticsReportRunController::class, 'index']);
        Route::get('/{id}', [AnalyticsReportRunController::class, 'show']);
        Route::post('/', [AnalyticsReportRunController::class, 'store'])->middleware('transactional');
    });
