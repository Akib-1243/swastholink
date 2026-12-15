<?php

use App\Modules\Diagnostics\TestCatalog\Controllers\DiagnosticTestController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:web', 'account.active', 'throttle:api'])->whereUuid('id')->group(function (): void {
    Route::get('/test-catalog', [DiagnosticTestController::class, 'index']);
    Route::get('/test-catalog/{id}', [DiagnosticTestController::class, 'show']);
    Route::post('/test-catalog', [DiagnosticTestController::class, 'store'])->middleware(['fresh', 'transactional']);
    Route::patch('/test-catalog/{id}', [DiagnosticTestController::class, 'update'])->middleware(['fresh', 'transactional']);
});
