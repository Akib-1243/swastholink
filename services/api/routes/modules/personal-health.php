<?php

use App\Modules\PersonalHealth\HealthGraph\Controllers\HealthGraphController;
use App\Modules\PersonalHealth\HealthPassport\Controllers\HealthPassportController;
use App\Modules\PersonalHealth\HealthProfiles\Controllers\HealthProfileController;
use App\Modules\PersonalHealth\HealthTimeline\Controllers\HealthRecordController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:web', 'account.active', 'throttle:api'])->prefix('patients/{patientId}')->whereUuid('patientId')->group(function (): void {
    Route::get('/health-profile', [HealthProfileController::class, 'show']);
    Route::get('/health-timeline', [HealthRecordController::class, 'index']);
    Route::get('/health-graph', [HealthGraphController::class, 'show']);
    Route::get('/health-passport', [HealthPassportController::class, 'show']);
    Route::post('/health-passport/generate', [HealthPassportController::class, 'generate'])->middleware('transactional');
});
