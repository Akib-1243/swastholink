<?php

use App\Modules\Intelligence\Assistance\Controllers\IntelligenceRequestController;
use App\Modules\Intelligence\Assistance\Controllers\IntelligenceReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:web', 'account.active', 'throttle:api'])->prefix('intelligence')->whereUuid('id')->group(function (): void {
    Route::get('/assisted-tasks', [IntelligenceRequestController::class, 'index']);
    Route::get('/assisted-tasks/{id}', [IntelligenceRequestController::class, 'show']);
    Route::post('/assisted-tasks', [IntelligenceRequestController::class, 'store']);
    Route::get('/ai-review', [IntelligenceReviewController::class, 'index']);
    Route::get('/ai-review/{id}', [IntelligenceReviewController::class, 'show']);
    Route::post('/ai-review', [IntelligenceReviewController::class, 'store']);
});
