<?php

use App\Modules\Interoperability\ConnectionManagement\Controllers\IntegrationConnectionController;
use App\Modules\Interoperability\DataExchange\Controllers\ExchangeController;
use App\Modules\Interoperability\DataTransformation\Controllers\TransformationController;
use App\Modules\Interoperability\ExternalSystems\Controllers\IntegrationController;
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
