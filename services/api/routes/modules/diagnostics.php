<?php

use App\Modules\Diagnostics\DiagnosticOrders\Controllers\DiagnosticOrderController;
use App\Modules\Diagnostics\DiagnosticResults\Controllers\DiagnosticResultController;
use App\Modules\Diagnostics\TestCatalog\Controllers\DiagnosticTestController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:web', 'account.active', 'throttle:api'])->whereUuid('id')->group(function (): void {
    Route::get('/diagnostic-orders', [DiagnosticOrderController::class, 'index'])->middleware('transactional');
    Route::get('/diagnostic-orders/{id}', [DiagnosticOrderController::class, 'index'])->middleware('transactional');
    Route::post('/diagnostic-orders', [DiagnosticOrderController::class, 'store'])->middleware('transactional');
    Route::post('/diagnostic-orders/{id}/cancel', [DiagnosticOrderController::class, 'cancel'])->middleware('transactional');
    Route::get('/test-catalog', [DiagnosticTestController::class, 'index']);
    Route::get('/test-catalog/{id}', [DiagnosticTestController::class, 'show']);
    Route::post('/test-catalog', [DiagnosticTestController::class, 'store'])->middleware(['fresh', 'transactional']);
    Route::patch('/test-catalog/{id}', [DiagnosticTestController::class, 'update'])->middleware(['fresh', 'transactional']);

    Route::get('/diagnostic-results', [DiagnosticResultController::class, 'index']);
    Route::get('/diagnostic-results/{id}', [DiagnosticResultController::class, 'show']);
    Route::post('/diagnostic-results', [DiagnosticResultController::class, 'store'])->middleware('transactional');
    Route::post('/diagnostic-results/{id}/amendments', [DiagnosticResultController::class, 'amend'])->middleware('transactional');
});
