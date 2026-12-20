<?php

use App\Modules\Diagnostics\DiagnosticOrders\Controllers\DiagnosticOrderController;
use App\Modules\Diagnostics\DiagnosticProcessing\Controllers\DiagnosticProcessingEventController;
use App\Modules\Diagnostics\DiagnosticQuality\Controllers\DiagnosticQualityReviewController;
use App\Modules\Diagnostics\DiagnosticReports\Controllers\DiagnosticReportController;
use App\Modules\Diagnostics\DiagnosticResults\Controllers\DiagnosticResultController;
use App\Modules\Diagnostics\Imaging\Controllers\ImagingStudyController;
use App\Modules\Diagnostics\Laboratory\Controllers\LaboratoryWorkItemController;
use App\Modules\Diagnostics\SpecimenManagement\Controllers\SpecimenController;
use App\Modules\Diagnostics\TestCatalog\Controllers\DiagnosticTestController;
use App\Modules\Diagnostics\TestCatalog\Controllers\TestOfferingController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:web', 'account.active', 'throttle:api'])->whereUuid('id')->group(function (): void {
    Route::get('/diagnostic-orders', [DiagnosticOrderController::class, 'index'])->middleware('transactional');
    Route::get('/diagnostic-orders/{id}', [DiagnosticOrderController::class, 'show'])->middleware('transactional');
    Route::post('/diagnostic-orders', [DiagnosticOrderController::class, 'store'])->middleware('transactional');
    Route::post('/diagnostic-orders/{id}/cancel', [DiagnosticOrderController::class, 'cancel'])->middleware('transactional');
    Route::get('/test-catalog', [DiagnosticTestController::class, 'index']);
    Route::get('/test-catalog/{id}', [DiagnosticTestController::class, 'show']);
    Route::post('/test-catalog', [DiagnosticTestController::class, 'store'])->middleware(['fresh', 'transactional']);
    Route::patch('/test-catalog/{id}', [DiagnosticTestController::class, 'update'])->middleware(['fresh', 'transactional']);
    Route::get('/test-offerings', [TestOfferingController::class, 'index']);
    Route::get('/test-offerings/{id}', [TestOfferingController::class, 'show']);
    Route::post('/test-offerings', [TestOfferingController::class, 'store'])->middleware(['fresh', 'transactional']);
    Route::patch('/test-offerings/{id}', [TestOfferingController::class, 'update'])->middleware(['fresh', 'transactional']);

    Route::get('/diagnostic-results', [DiagnosticResultController::class, 'index']);
    Route::get('/diagnostic-results/{id}', [DiagnosticResultController::class, 'show']);
    Route::post('/diagnostic-results', [DiagnosticResultController::class, 'store'])->middleware('transactional');
    Route::post('/diagnostic-results/{id}/amendments', [DiagnosticResultController::class, 'amend'])->middleware('transactional');

    Route::prefix('/diagnostics')->group(function (): void {
        Route::get('/specimen-management', [SpecimenController::class, 'index']);
        Route::get('/specimen-management/search', [SpecimenController::class, 'search']);
        Route::get('/specimen-management/{id}/events', [SpecimenController::class, 'events']);
        Route::get('/specimen-management/{id}', [SpecimenController::class, 'show']);
        Route::get('/laboratory', [LaboratoryWorkItemController::class, 'index']);
        Route::get('/laboratory/{id}', [LaboratoryWorkItemController::class, 'show']);
        Route::get('/imaging', [ImagingStudyController::class, 'index']);
        Route::get('/imaging/{id}', [ImagingStudyController::class, 'show']);
        Route::get('/diagnostic-processing', [DiagnosticProcessingEventController::class, 'index']);
        Route::get('/diagnostic-processing/{id}', [DiagnosticProcessingEventController::class, 'show']);
        Route::get('/diagnostic-quality', [DiagnosticQualityReviewController::class, 'index']);
        Route::get('/diagnostic-quality/{id}', [DiagnosticQualityReviewController::class, 'show']);
        Route::get('/diagnostic-reports', [DiagnosticReportController::class, 'index']);
        Route::get('/diagnostic-reports/{id}', [DiagnosticReportController::class, 'show']);
        Route::post('/diagnostic-reports', [DiagnosticReportController::class, 'store'])->middleware('transactional');
        Route::middleware('transactional')->group(function (): void {
            Route::post('/specimen-management', [SpecimenController::class, 'store']);
            Route::post('/specimen-management/{id}/collect', [SpecimenController::class, 'collect']);
            Route::post('/specimen-management/{id}/receive', [SpecimenController::class, 'receive']);
            Route::post('/specimen-management/{id}/reject', [SpecimenController::class, 'reject']);
            Route::post('/specimen-management/{id}/discard', [SpecimenController::class, 'discard']);
            Route::post('/laboratory', [LaboratoryWorkItemController::class, 'store']);
            Route::post('/laboratory/{id}/start', [LaboratoryWorkItemController::class, 'start']);
            Route::post('/laboratory/{id}/submit-review', [LaboratoryWorkItemController::class, 'submitReview']);
            Route::post('/laboratory/{id}/complete', [LaboratoryWorkItemController::class, 'complete']);
            Route::post('/laboratory/{id}/cancel', [LaboratoryWorkItemController::class, 'cancel']);
            Route::post('/imaging', [ImagingStudyController::class, 'store']);
            Route::post('/imaging/{id}/make-available', [ImagingStudyController::class, 'makeAvailable']);
            Route::post('/imaging/{id}/report', [ImagingStudyController::class, 'report']);
            Route::post('/imaging/{id}/cancel', [ImagingStudyController::class, 'cancel']);
            Route::post('/diagnostic-processing', [DiagnosticProcessingEventController::class, 'store']);
            Route::post('/diagnostic-quality', [DiagnosticQualityReviewController::class, 'store']);
        });
    });
});
