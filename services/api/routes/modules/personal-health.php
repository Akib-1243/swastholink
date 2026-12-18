<?php

declare(strict_types=1);

use App\Modules\HealthcareNetwork\PatientRelationships\Controllers\PatientRelationshipController;
use App\Modules\PersonalHealth\FamilyHealth\Controllers\FamilyMemberController;
use App\Modules\PersonalHealth\HealthGraph\Controllers\HealthGraphController;
use App\Modules\PersonalHealth\HealthMonitoring\Controllers\HealthMonitoringController;
use App\Modules\PersonalHealth\HealthMonitoring\Controllers\HealthMonitoringPlanController;
use App\Modules\PersonalHealth\HealthPassport\Controllers\HealthPassportController;
use App\Modules\PersonalHealth\HealthProfiles\Controllers\HealthProfileController;
use App\Modules\PersonalHealth\HealthTimeline\Controllers\HealthRecordController;
use App\Modules\PersonalHealth\MaternalHealth\Controllers\MaternalHealthEpisodeController;
use App\Modules\PersonalHealth\PreventiveHealth\Controllers\PreventiveHealthPlanController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:web', 'account.active', 'throttle:api'])->prefix('patients/{patientId}')->whereUuid('patientId')->group(function (): void {
    Route::get('/health-profile', [HealthProfileController::class, 'show']);
    Route::get('/health-timeline', [HealthRecordController::class, 'index']);
    Route::get('/health-graph', [HealthGraphController::class, 'show']);
    Route::get('/health-passport', [HealthPassportController::class, 'show']);
    Route::post('/health-passport/generate', [HealthPassportController::class, 'generate'])->middleware('transactional');
});

Route::middleware(['auth:web', 'account.active', 'throttle:api', 'transactional'])->prefix('personal-health')->whereUuid('id')->group(function (): void {
    Route::get('/health-monitoring', [HealthMonitoringPlanController::class, 'index']);
    Route::get('/health-monitoring/measurements', [HealthMonitoringController::class, 'measurements']);
    Route::get('/health-monitoring/{id}', [HealthMonitoringPlanController::class, 'show']);
    Route::post('/health-monitoring', [HealthMonitoringPlanController::class, 'store']);
    Route::post('/health-monitoring/{id}/pause', [HealthMonitoringPlanController::class, 'pause']);
    Route::post('/health-monitoring/{id}/resume', [HealthMonitoringPlanController::class, 'resume']);
    Route::post('/health-monitoring/{id}/end', [HealthMonitoringPlanController::class, 'end']);
    Route::post('/health-monitoring/{id}/measurements', [HealthMonitoringPlanController::class, 'measure']);
    Route::get('/preventive-health', [PreventiveHealthPlanController::class, 'index']);
    Route::get('/preventive-health/{id}', [PreventiveHealthPlanController::class, 'show']);
    Route::post('/preventive-health', [PreventiveHealthPlanController::class, 'store']);
    Route::post('/preventive-health/{id}/complete', [PreventiveHealthPlanController::class, 'complete']);
    Route::post('/preventive-health/{id}/decline', [PreventiveHealthPlanController::class, 'decline']);
    Route::post('/preventive-health/{id}/cancel', [PreventiveHealthPlanController::class, 'cancel']);
    Route::get('/maternal-health', [MaternalHealthEpisodeController::class, 'index']);
    Route::get('/maternal-health/{id}', [MaternalHealthEpisodeController::class, 'show']);
    Route::post('/maternal-health', [MaternalHealthEpisodeController::class, 'store']);
    Route::post('/maternal-health/{id}/complete', [MaternalHealthEpisodeController::class, 'complete']);
    Route::post('/maternal-health/{id}/end', [MaternalHealthEpisodeController::class, 'end']);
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
    Route::post('/patient-relationships/{id}/accept', [PatientRelationshipController::class, 'accept'])
        ->middleware(['throttle:5,15,accept:', 'transactional']);
    Route::post('/patient-relationships/{id}/decline', [PatientRelationshipController::class, 'decline'])
        ->middleware(['throttle:5,15,decline:', 'transactional']);
});
