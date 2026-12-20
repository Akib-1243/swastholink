<?php

declare(strict_types=1);

use App\Modules\MedicationManagement\MedicationAdministration\Controllers\MedicationAdministrationController;
use App\Modules\MedicationManagement\MedicationCatalog\Controllers\MedicationCatalogController;
use App\Modules\MedicationManagement\MedicationDispensing\Controllers\MedicationDispenseController;
use App\Modules\MedicationManagement\MedicationReconciliation\Controllers\MedicationReconciliationController;
use App\Modules\MedicationManagement\MedicationSafety\Controllers\MedicationSafetyReviewController;
use App\Modules\MedicationManagement\Prescriptions\Controllers\PrescriptionController;
use App\Modules\MedicationManagement\Prescriptions\Controllers\PrescriptionVerifyController;
use App\Modules\MedicationManagement\Refills\Controllers\RefillRequestController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:web', 'account.active', 'throttle:api'])->whereUuid('id')->group(function (): void {
    Route::get('/prescriptions', [PrescriptionController::class, 'index']);
    Route::get('/prescriptions/{id}', [PrescriptionController::class, 'show']);
    Route::get('/prescriptions/{id}/verify', [PrescriptionVerifyController::class, 'verify']);
    Route::post('/prescriptions', [PrescriptionController::class, 'store'])->middleware('transactional');
    Route::post('/prescriptions/{id}/amendments', [PrescriptionController::class, 'amend'])->middleware('transactional');
    Route::post('/prescriptions/{id}/cancel', [PrescriptionController::class, 'amend'])->middleware('transactional');

    Route::prefix('medication-management')->group(function (): void {
        Route::get('/medication-catalog', [MedicationCatalogController::class, 'index']);
        Route::get('/medication-catalog/{id}', [MedicationCatalogController::class, 'show']);
        Route::post('/medication-catalog', [MedicationCatalogController::class, 'store'])->middleware(['fresh', 'transactional']);
        Route::patch('/medication-catalog/{id}', [MedicationCatalogController::class, 'update'])->middleware(['fresh', 'transactional']);
    });
    Route::prefix('medication-management')->middleware('transactional')->group(function (): void {
        Route::get('/medication-dispensing', [MedicationDispenseController::class, 'index']);
        Route::get('/medication-dispensing/{id}', [MedicationDispenseController::class, 'show']);
        Route::post('/medication-dispensing', [MedicationDispenseController::class, 'store']);
        Route::post('/medication-dispensing/{id}/return', [MedicationDispenseController::class, 'return']);
        Route::post('/medication-dispensing/{id}/mark-in-error', [MedicationDispenseController::class, 'markInError']);
        Route::get('/medication-administration', [MedicationAdministrationController::class, 'index']);
        Route::get('/medication-administration/{id}', [MedicationAdministrationController::class, 'show']);
        Route::post('/medication-administration', [MedicationAdministrationController::class, 'store']);
        Route::post('/medication-administration/{id}/give', [MedicationAdministrationController::class, 'give']);
        Route::post('/medication-administration/{id}/miss', [MedicationAdministrationController::class, 'miss']);
        Route::post('/medication-administration/{id}/refuse', [MedicationAdministrationController::class, 'refuse']);
        Route::post('/medication-administration/{id}/mark-in-error', [MedicationAdministrationController::class, 'markInError']);
        Route::get('/medication-reconciliation', [MedicationReconciliationController::class, 'index']);
        Route::get('/medication-reconciliation/{id}', [MedicationReconciliationController::class, 'show']);
        Route::post('/medication-reconciliation', [MedicationReconciliationController::class, 'store']);
        Route::post('/medication-reconciliation/{id}/amendments', [MedicationReconciliationController::class, 'amend']);
        Route::post('/medication-reconciliation/{id}/complete', [MedicationReconciliationController::class, 'complete']);
        Route::get('/medication-safety', [MedicationSafetyReviewController::class, 'index']);
        Route::get('/medication-safety/{id}', [MedicationSafetyReviewController::class, 'show']);
        Route::post('/medication-safety', [MedicationSafetyReviewController::class, 'store']);
        Route::post('/medication-safety/{id}/accept', [MedicationSafetyReviewController::class, 'accept']);
        Route::post('/medication-safety/{id}/override', [MedicationSafetyReviewController::class, 'override']);
        Route::get('/refills', [RefillRequestController::class, 'index']);
        Route::get('/refills/{id}', [RefillRequestController::class, 'show']);
        Route::post('/refills', [RefillRequestController::class, 'store']);
        Route::post('/refills/{id}/approve', [RefillRequestController::class, 'approve']);
        Route::post('/refills/{id}/decline', [RefillRequestController::class, 'decline']);
        Route::post('/refills/{id}/cancel', [RefillRequestController::class, 'cancel']);
    });
});
