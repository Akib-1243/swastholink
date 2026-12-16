<?php

declare(strict_types=1);

use App\Modules\MedicationManagement\Prescriptions\Controllers\PrescriptionController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:web', 'account.active', 'throttle:api'])->whereUuid('id')->group(function (): void {
    Route::get('/prescriptions', [PrescriptionController::class, 'index']);
    Route::get('/prescriptions/{id}', [PrescriptionController::class, 'show']);
    Route::post('/prescriptions', [PrescriptionController::class, 'store'])->middleware('transactional');
    Route::post('/prescriptions/{id}/amendments', [PrescriptionController::class, 'amend'])->middleware('transactional');
    Route::post('/prescriptions/{id}/cancel', [PrescriptionController::class, 'amend'])->middleware('transactional');
});
