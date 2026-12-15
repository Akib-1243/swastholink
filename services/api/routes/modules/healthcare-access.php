<?php

use App\Modules\HealthcareAccess\HealthcarePackages\Controllers\HealthcarePackageController;
use App\Modules\HealthcareAccess\ServiceCatalog\Controllers\HealthcareServiceController;
use Illuminate\Support\Facades\Route;

// Public discovery is in discovery.php.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])->whereUuid('id')->group(function (): void {
    Route::get('/service-catalog', [HealthcareServiceController::class, 'index']);
    Route::get('/service-catalog/{id}', [HealthcareServiceController::class, 'show']);
    Route::post('/service-catalog', [HealthcareServiceController::class, 'store'])->middleware(['fresh', 'transactional']);
    Route::patch('/service-catalog/{id}', [HealthcareServiceController::class, 'update'])->middleware(['fresh', 'transactional']);

    Route::get('/healthcare-packages', [HealthcarePackageController::class, 'index']);
    Route::get('/healthcare-packages/{id}', [HealthcarePackageController::class, 'show']);
    Route::post('/healthcare-packages', [HealthcarePackageController::class, 'store'])->middleware(['fresh', 'transactional']);
    Route::patch('/healthcare-packages/{id}', [HealthcarePackageController::class, 'update'])->middleware(['fresh', 'transactional']);
});
