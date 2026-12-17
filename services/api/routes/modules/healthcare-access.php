<?php

use App\Modules\HealthcareAccess\Bookings\Controllers\BookingController;
use App\Modules\HealthcareAccess\HealthcarePackages\Controllers\HealthcarePackageController;
use App\Modules\HealthcareAccess\Offerings\Controllers\ServiceOfferingController;
use App\Modules\HealthcareAccess\Orders\Controllers\AccessOrderController;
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

// The services providers offer, so a patient can choose one to book.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])->whereUuid('id')->group(function (): void {
    Route::get('/healthcare-access/offerings', [ServiceOfferingController::class, 'index']);
    Route::get('/healthcare-access/offerings/{id}', [ServiceOfferingController::class, 'show']);
});

// A patient's own bookings and orders. Writing one is a business event, so it is audited.
Route::middleware(['auth:web', 'account.active', 'throttle:api', 'transactional'])->whereUuid('id')->group(function (): void {
    Route::get('/healthcare-access/bookings', [BookingController::class, 'index']);
    Route::get('/healthcare-access/bookings/{id}', [BookingController::class, 'show']);
    Route::post('/healthcare-access/bookings', [BookingController::class, 'store']);

    Route::get('/healthcare-access/orders', [AccessOrderController::class, 'index']);
    Route::get('/healthcare-access/orders/{id}', [AccessOrderController::class, 'show']);
    Route::post('/healthcare-access/orders', [AccessOrderController::class, 'store']);
});
