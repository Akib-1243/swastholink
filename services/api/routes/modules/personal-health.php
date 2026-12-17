<?php

declare(strict_types=1);

use App\Modules\PersonalHealth\FamilyHealth\Controllers\FamilyMemberController;
use App\Modules\PersonalHealth\FamilyHealth\Controllers\PatientRelationshipController;
use App\Modules\PersonalHealth\HealthGraph\Controllers\HealthGraphController;
use App\Modules\PersonalHealth\HealthMonitoring\Controllers\HealthMonitoringController;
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

Route::middleware(['auth:web', 'account.active', 'throttle:api'])->whereUuid('id')->group(function (): void {
    Route::get('/family-members', [FamilyMemberController::class, 'index']);
    Route::get('/family-members/{id}', [FamilyMemberController::class, 'show']);
    Route::post('/family-members', [FamilyMemberController::class, 'store'])->middleware('transactional');
    Route::post('/family-members/{id}/revoke', [FamilyMemberController::class, 'revoke'])->middleware('transactional');

    Route::get('/patient-relationships', [PatientRelationshipController::class, 'index']);
    Route::get('/patient-relationships/{id}', [PatientRelationshipController::class, 'show']);
    Route::post('/patient-relationships', [PatientRelationshipController::class, 'store'])->middleware('transactional');
    Route::post('/patient-relationships/{id}/revoke', [PatientRelationshipController::class, 'revoke'])->middleware('transactional');

    Route::prefix('personal-health')->group(function (): void {
        Route::get('/health-monitoring', [HealthMonitoringController::class, 'index']);
        Route::get('/health-monitoring/measurements', [HealthMonitoringController::class, 'measurements']);
        Route::get('/health-monitoring/{id}', [HealthMonitoringController::class, 'show']);
    });
});
