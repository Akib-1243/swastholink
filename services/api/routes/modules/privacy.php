<?php

use App\Modules\Privacy\AccessGrants\Controllers\AccessGrantController;
use App\Modules\Privacy\ConsentManagement\Controllers\ConsentController;
use App\Modules\Privacy\DataRetention\Controllers\ProcessingRecordController;
use App\Modules\Privacy\DataRetention\Controllers\RetentionRuleController;
use App\Modules\Privacy\DataSubjectRequests\Controllers\DataSubjectRequestController;
use App\Modules\Privacy\PrivacyPreferences\Controllers\PrivacyPreferenceController;
use App\Modules\Privacy\RecordSharing\Controllers\ShareLinkController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:web', 'account.active', 'throttle:api'])->whereUuid('id')->group(function (): void {
    Route::get('/consents', [ConsentController::class, 'index']);
    Route::get('/consents/{id}', [ConsentController::class, 'show']);
    Route::post('/consents', [ConsentController::class, 'store'])->middleware(['fresh', 'transactional']);
    // Stopping access must never wait for a password.
    Route::post('/consents/{id}/deny', [ConsentController::class, 'deny'])->middleware('transactional');
    Route::post('/consents/{id}/revoke', [ConsentController::class, 'revoke'])->middleware('transactional');

    Route::get('/record-shares', [ShareLinkController::class, 'index']);
    Route::get('/record-shares/{id}', [ShareLinkController::class, 'show']);
    Route::post('/record-shares', [ShareLinkController::class, 'store'])->middleware('transactional');
    Route::post('/record-shares/{id}/revoke', [ShareLinkController::class, 'revoke'])->middleware('transactional');
    Route::post('/record-shares/resolve', [ShareLinkController::class, 'resolve'])->middleware('transactional');

    Route::get('/privacy/access-grants', [AccessGrantController::class, 'index']);
    Route::get('/privacy/access-grants/{id}', [AccessGrantController::class, 'show']);
    Route::post('/privacy/access-grants', [AccessGrantController::class, 'store'])->middleware(['fresh', 'transactional']);
    Route::post('/privacy/access-grants/{id}/revoke', [AccessGrantController::class, 'revoke'])->middleware('transactional');

    Route::get('/privacy/privacy-preferences', [PrivacyPreferenceController::class, 'index']);
    Route::get('/privacy/privacy-preferences/{id}', [PrivacyPreferenceController::class, 'show']);
    Route::post('/privacy/privacy-preferences', [PrivacyPreferenceController::class, 'store'])->middleware('transactional');
    Route::patch('/privacy/privacy-preferences/{id}', [PrivacyPreferenceController::class, 'update'])->middleware('transactional');

    Route::get('/privacy/data-subject-requests', [DataSubjectRequestController::class, 'index']);
    Route::get('/privacy/data-subject-requests/{id}', [DataSubjectRequestController::class, 'show']);
    Route::post('/privacy/data-subject-requests', [DataSubjectRequestController::class, 'store'])->middleware(['fresh', 'transactional']);
    Route::post('/privacy/data-subject-requests/{id}/complete', [DataSubjectRequestController::class, 'complete'])->middleware(['fresh', 'transactional']);
    Route::post('/privacy/data-subject-requests/{id}/refuse', [DataSubjectRequestController::class, 'refuse'])->middleware(['fresh', 'transactional']);

    Route::get('/privacy/data-retention', [RetentionRuleController::class, 'index']);
    Route::get('/privacy/data-retention/{id}', [RetentionRuleController::class, 'show']);
    Route::post('/privacy/data-retention', [RetentionRuleController::class, 'store'])->middleware(['fresh', 'transactional']);
    Route::post('/privacy/data-retention/{id}/review', [RetentionRuleController::class, 'review'])->middleware(['fresh', 'transactional']);

    Route::get('/privacy/processing-records', [ProcessingRecordController::class, 'index']);
    Route::get('/privacy/processing-records/{id}', [ProcessingRecordController::class, 'show']);
    Route::post('/privacy/processing-records', [ProcessingRecordController::class, 'store'])->middleware('transactional');
});
