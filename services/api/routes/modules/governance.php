<?php

declare(strict_types=1);

use App\Modules\Governance\ClinicalSafety\Controllers\ClinicalSafetyCaseController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:web', 'account.active', 'throttle:api', 'transactional'])->prefix('governance')->whereUuid('id')->group(function (): void {
    Route::get('/clinical-safety', [ClinicalSafetyCaseController::class, 'index']);
    Route::get('/clinical-safety/{id}', [ClinicalSafetyCaseController::class, 'show']);
    Route::post('/clinical-safety', [ClinicalSafetyCaseController::class, 'store']);
    Route::post('/clinical-safety/{id}/submit', [ClinicalSafetyCaseController::class, 'submit']);
    Route::post('/clinical-safety/{id}/approve', [ClinicalSafetyCaseController::class, 'approve']);
    Route::post('/clinical-safety/{id}/close', [ClinicalSafetyCaseController::class, 'close']);
});
