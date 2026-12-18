<?php

use App\Modules\Intelligence\AIReview\Controllers\AiReviewController;
use App\Modules\Intelligence\AssistedTasks\Controllers\IntelligenceRequestController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:web', 'account.active', 'throttle:api'])->prefix('intelligence')->whereUuid('id')->group(function (): void {
    Route::get('/assisted-tasks', [IntelligenceRequestController::class, 'index']);
    Route::get('/assisted-tasks/{id}', [IntelligenceRequestController::class, 'show']);
    Route::post('/assisted-tasks', [IntelligenceRequestController::class, 'store']);
    Route::get('/ai-review', [AiReviewController::class, 'index']);
    Route::get('/ai-review/{id}', [AiReviewController::class, 'show']);
    Route::post('/ai-review', [AiReviewController::class, 'store']);
});
