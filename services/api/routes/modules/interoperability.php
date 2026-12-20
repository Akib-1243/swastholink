<?php

use App\Modules\Interoperability\ConnectionManagement\Controllers\IntegrationConnectionController;
use App\Modules\Interoperability\DataExchange\Controllers\ExchangeController;
use App\Modules\Interoperability\DataTransformation\Controllers\TransformationController;
use App\Modules\Interoperability\ExternalOrganizations\Controllers\ExternalOrganizationController;
use App\Modules\Interoperability\ExternalSystems\Controllers\IntegrationController;
use App\Modules\Interoperability\IntegrationGateway\Controllers\InboundMessageController;
use App\Modules\Interoperability\IntegrationGateway\Controllers\IntegrationIngressEventController;
use App\Modules\Interoperability\IntegrationGateway\Controllers\ShrSubmissionController;
use App\Modules\Interoperability\PatientMatching\Controllers\ExternalIdentifierController;
use App\Modules\Interoperability\PatientMatching\Controllers\PatientMatchReviewController;
use App\Modules\Interoperability\Reconciliation\Controllers\ExchangeReconciliationController;
use App\Modules\Interoperability\Synchronization\Controllers\SynchronizationController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:web', 'account.active', 'throttle:api'])->whereUuid('id')->group(function (): void {
    Route::get('/external-systems', [IntegrationController::class, 'index']);
    Route::get('/external-systems/{id}', [IntegrationController::class, 'show']);
    Route::post('/external-systems', [IntegrationController::class, 'store'])->middleware(['fresh', 'transactional']);
    Route::patch('/external-systems/{id}', [IntegrationController::class, 'update'])->middleware(['fresh', 'transactional']);
    // Stopping a system must never wait for a password.
    Route::post('/external-systems/{id}/disable', [IntegrationController::class, 'disable'])->middleware('transactional');

    Route::get('/system-connections', [IntegrationConnectionController::class, 'index']);
    Route::get('/system-connections/{id}', [IntegrationConnectionController::class, 'show']);
    Route::post('/system-connections', [IntegrationConnectionController::class, 'store'])->middleware(['fresh', 'transactional']);
    Route::post('/system-connections/{id}/activate', [IntegrationConnectionController::class, 'activate'])->middleware(['fresh', 'transactional']);
    Route::post('/system-connections/{id}/revoke', [IntegrationConnectionController::class, 'revoke'])->middleware('transactional');

    Route::get('/exchanges', [ExchangeController::class, 'index']);
    Route::get('/exchanges/{id}', [ExchangeController::class, 'show']);
    Route::post('/exchanges/{id}/retry', [ExchangeController::class, 'retry'])->middleware('transactional');
    Route::get('/transformations/{id}', [TransformationController::class, 'show']);

    Route::get('/synchronizations', [SynchronizationController::class, 'index']);
    Route::get('/synchronizations/{id}', [SynchronizationController::class, 'show']);
    Route::post('/synchronizations/{id}/retry', [SynchronizationController::class, 'retry'])->middleware('transactional');
});

// ExternalOrganizations: external organizations.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('interoperability/external-organizations')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [ExternalOrganizationController::class, 'index']);
        Route::get('/{id}', [ExternalOrganizationController::class, 'show']);
        Route::post('/', [ExternalOrganizationController::class, 'store'])->middleware('transactional');
        Route::patch('/{id}', [ExternalOrganizationController::class, 'update'])->middleware('transactional');
    });

// IntegrationGateway: integration gateway.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('interoperability/integration-gateway')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [IntegrationIngressEventController::class, 'index']);
        Route::get('/{id}', [IntegrationIngressEventController::class, 'show']);
        Route::post('/', [IntegrationIngressEventController::class, 'store'])->middleware('transactional');
    });

// PatientMatching: patient matching.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('interoperability/patient-matching')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [PatientMatchReviewController::class, 'index']);
        Route::get('/{id}', [PatientMatchReviewController::class, 'show']);
        Route::post('/candidates', [PatientMatchReviewController::class, 'storeCandidate'])->middleware('transactional');
        Route::post('/{id}/review', [PatientMatchReviewController::class, 'review'])->middleware('transactional');
    });

// Reconciliation: reconciliation.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('interoperability/reconciliation')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [ExchangeReconciliationController::class, 'index']);
        Route::get('/{id}', [ExchangeReconciliationController::class, 'show']);
        Route::post('/{id}/resolve', [ExchangeReconciliationController::class, 'resolve'])->middleware('transactional');
    });

// ExternalIdentifiers: partner id mappings (gap G-11).
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('interoperability/external-identifiers')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [ExternalIdentifierController::class, 'index']);
        Route::get('/{id}', [ExternalIdentifierController::class, 'show']);
        Route::post('/', [ExternalIdentifierController::class, 'store'])->middleware('transactional');
    });

// InboundMessages: inbound message store and replay (gap G-19).
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('interoperability/inbound-messages')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [InboundMessageController::class, 'index']);
        Route::get('/{id}', [InboundMessageController::class, 'show']);
        Route::post('/{id}/replay', [InboundMessageController::class, 'replay'])->middleware('transactional');
    });

// ShrConnector: outbound Shared Health Record connector, disabled until DGHS approves an endpoint (gap G-20).
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('interoperability/shr')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/status', [ShrSubmissionController::class, 'status']);
        Route::get('/submissions', [ShrSubmissionController::class, 'index']);
        Route::get('/submissions/{id}', [ShrSubmissionController::class, 'show']);
        Route::post('/submissions', [ShrSubmissionController::class, 'store'])->middleware('transactional');
        Route::post('/submissions/{id}/retry', [ShrSubmissionController::class, 'retry'])->middleware('transactional');
    });
