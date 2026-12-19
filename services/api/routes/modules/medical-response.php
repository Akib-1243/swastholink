<?php

declare(strict_types=1);

use App\Modules\MedicalResponse\ActiveResponses\Controllers\ActiveResponseController;
use Illuminate\Support\Facades\Route;

// An active response is the progress of one unit answering one request.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('medical-response')
    ->whereUuid('id')
    ->group(function (): void {
        Route::post('/active-responses/{id}/dispatch', [ActiveResponseController::class, 'dispatch'])->middleware('transactional');
        Route::post('/active-responses/{id}/arrive', [ActiveResponseController::class, 'arrive'])->middleware('transactional');
        Route::post('/active-responses/{id}/transport', [ActiveResponseController::class, 'transport'])->middleware('transactional');
        Route::post('/active-responses/{id}/hand-over', [ActiveResponseController::class, 'handOver'])->middleware('transactional');
        Route::post('/active-responses/{id}/end', [ActiveResponseController::class, 'end'])->middleware('transactional');
        Route::post('/active-responses/{id}/cancel', [ActiveResponseController::class, 'cancel'])->middleware('transactional');
    });
