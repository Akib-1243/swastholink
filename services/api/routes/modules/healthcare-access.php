<?php

use App\Modules\HealthcareAccess\Availability\Controllers\OfferingAvailabilityController;
use App\Modules\HealthcareAccess\Bookings\Controllers\BookingController;
use App\Modules\HealthcareAccess\Fulfillment\Controllers\FulfillmentEventController;
use App\Modules\HealthcareAccess\HealthcarePackages\Controllers\HealthcarePackageController;
use App\Modules\HealthcareAccess\Listings\Controllers\ListingController;
use App\Modules\HealthcareAccess\Listings\Controllers\ListingModerationController;
use App\Modules\HealthcareAccess\Offerings\Controllers\ServiceOfferingController;
use App\Modules\HealthcareAccess\Orders\Controllers\AccessOrderController;
use App\Modules\HealthcareAccess\Promotions\Controllers\PromotionController;
use App\Modules\HealthcareAccess\Reservations\Controllers\ReservationController;
use App\Modules\HealthcareAccess\Reviews\Controllers\ReviewController;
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
    Route::post('/healthcare-packages/{id}/archive', [HealthcarePackageController::class, 'archive'])->middleware(['fresh', 'transactional']);
    Route::delete('/healthcare-packages/{id}', [HealthcarePackageController::class, 'destroy'])->middleware(['fresh', 'transactional']);
});

// The services providers offer, so a patient can choose one to book.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])->whereUuid('id')->group(function (): void {
    Route::get('/healthcare-access/offerings', [ServiceOfferingController::class, 'index']);
    Route::get('/healthcare-access/offerings/{id}', [ServiceOfferingController::class, 'show']);
    Route::post('/healthcare-access/offerings', [ServiceOfferingController::class, 'store'])->middleware('transactional');
    Route::patch('/healthcare-access/offerings/{id}', [ServiceOfferingController::class, 'update'])->middleware('transactional');
});

// A patient's own bookings and orders. Writing one is a business event, so it is audited.
Route::middleware(['auth:web', 'account.active', 'throttle:api', 'transactional'])->whereUuid('id')->group(function (): void {
    Route::get('/healthcare-access/bookings', [BookingController::class, 'index']);
    Route::get('/healthcare-access/bookings/{id}', [BookingController::class, 'show']);
    Route::post('/healthcare-access/bookings', [BookingController::class, 'store']);
    Route::post('/healthcare-access/bookings/{id}/confirm', [BookingController::class, 'confirm']);
    Route::post('/healthcare-access/bookings/{id}/complete', [BookingController::class, 'complete']);
    Route::post('/healthcare-access/bookings/{id}/cancel', [BookingController::class, 'cancel']);
    Route::post('/healthcare-access/bookings/{id}/no-show', [BookingController::class, 'noShow']);

    Route::get('/healthcare-access/orders', [AccessOrderController::class, 'index']);
    Route::get('/healthcare-access/orders/{id}', [AccessOrderController::class, 'show']);
    Route::post('/healthcare-access/orders', [AccessOrderController::class, 'store']);
    Route::post('/healthcare-access/orders/{id}/place', [AccessOrderController::class, 'place']);
    Route::post('/healthcare-access/orders/{id}/accept', [AccessOrderController::class, 'accept']);
    Route::post('/healthcare-access/orders/{id}/complete', [AccessOrderController::class, 'complete']);
    Route::post('/healthcare-access/orders/{id}/cancel', [AccessOrderController::class, 'cancel']);
});

// The place a patient holds for a few minutes while they pay.
Route::middleware(['auth:web', 'account.active', 'throttle:api', 'transactional'])->whereUuid('id')->group(function (): void {
    Route::get('/healthcare-access/reservations', [ReservationController::class, 'index']);
    Route::get('/healthcare-access/reservations/{id}', [ReservationController::class, 'show']);
    Route::post('/healthcare-access/reservations', [ReservationController::class, 'store'])->middleware('transactional');
    Route::post('/healthcare-access/reservations/{id}/use', [ReservationController::class, 'use']);
    Route::post('/healthcare-access/reservations/{id}/release', [ReservationController::class, 'release']);
});

// Reviews, and the reports a patient or a provider may raise about one.
Route::middleware(['auth:web', 'account.active', 'throttle:api', 'transactional'])->whereUuid('id')->group(function (): void {
    Route::get('/healthcare-access/reviews', [ReviewController::class, 'index']);
    Route::get('/healthcare-access/reviews/{id}', [ReviewController::class, 'show']);
    Route::post('/healthcare-access/reviews', [ReviewController::class, 'store'])->middleware('transactional');
    Route::post('/healthcare-access/reviews/{id}/report', [ReviewController::class, 'report'])->middleware('transactional');
    Route::post('/healthcare-access/reviews/reports/{reportId}/uphold', [ReviewController::class, 'uphold']);
    Route::post('/healthcare-access/reviews/reports/{reportId}/dismiss', [ReviewController::class, 'dismiss']);
});

// Fulfillment: fulfillment.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('healthcare-access/fulfillment')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [FulfillmentEventController::class, 'index']);
        Route::get('/{id}', [FulfillmentEventController::class, 'show']);
        Route::post('/', [FulfillmentEventController::class, 'store'])->middleware('transactional');
    });

// Listings: listings.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('healthcare-access/listings')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [ListingController::class, 'index']);
        Route::get('/{id}', [ListingController::class, 'show']);
        Route::post('/', [ListingController::class, 'store'])->middleware('transactional');
        Route::patch('/{id}', [ListingController::class, 'update'])->middleware('transactional');
    });

// Promotions: promotions.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('healthcare-access/promotions')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [PromotionController::class, 'index']);
        Route::get('/{id}', [PromotionController::class, 'show']);
        Route::post('/', [PromotionController::class, 'store'])->middleware('transactional');
        Route::patch('/{id}', [PromotionController::class, 'update'])->middleware('transactional');
    });

// Availability: availability.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('healthcare-access/availability')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [OfferingAvailabilityController::class, 'index']);
        Route::get('/{id}', [OfferingAvailabilityController::class, 'show']);
        Route::post('/', [OfferingAvailabilityController::class, 'store'])->middleware('transactional');
        Route::patch('/{id}', [OfferingAvailabilityController::class, 'update'])->middleware('transactional');
    });

// Platform reviewers take one provider listing off the public site, or put it back.
Route::middleware(['auth:web', 'account.active', 'throttle:api', 'fresh', 'transactional'])->whereUuid('id')->group(function (): void {
    Route::get('/listing-moderation', [ListingModerationController::class, 'index']);
    foreach (['test-offerings' => 'test_offering', 'healthcare-access/offerings' => 'service_offering', 'healthcare-packages' => 'package'] as $path => $kind) {
        Route::post("/{$path}/{id}/suspend", [ListingModerationController::class, 'suspend'])->defaults('kind', $kind);
        Route::post("/{$path}/{id}/restore", [ListingModerationController::class, 'restore'])->defaults('kind', $kind);
    }
});
