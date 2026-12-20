<?php

use App\Modules\CareDelivery\Scheduling\Controllers\SlotController;
use App\Modules\ContentManagement\Articles\Controllers\PublicArticleController;
use App\Modules\ContentManagement\Pages\Controllers\PublicPageController;
use App\Modules\HealthcareAccess\Discovery\Controllers\DiscoveryController;
use App\Modules\HealthcareAccess\Discovery\Controllers\ServiceDiscoveryController;
use Illuminate\Support\Facades\Route;

// Public and read-only. Mounted without the web middleware, so a visitor gets no session or cookie.
Route::middleware('throttle:discovery')->prefix('discovery')->group(function (): void {
    Route::get('/', [DiscoveryController::class, 'search']);
    Route::get('/professionals', [DiscoveryController::class, 'professionals']);
    Route::get('/professionals/{profession}/{slug}', [DiscoveryController::class, 'professional']);
    Route::get('/organizations', [DiscoveryController::class, 'organizations']);
    Route::get('/organizations/{organizationType}/{slug}', [DiscoveryController::class, 'organization']);
    Route::get('/specialties', [ServiceDiscoveryController::class, 'specialties']);
    Route::get('/specialties/{slug}', [ServiceDiscoveryController::class, 'specialty']);
    Route::get('/services', [ServiceDiscoveryController::class, 'services']);
    Route::get('/services/{slug}', [ServiceDiscoveryController::class, 'service']);
    Route::get('/tests', [ServiceDiscoveryController::class, 'tests']);
    Route::get('/tests/{slug}', [ServiceDiscoveryController::class, 'test']);
    Route::get('/packages', [ServiceDiscoveryController::class, 'packages']);
    Route::get('/packages/{slug}', [ServiceDiscoveryController::class, 'package']);
    // A visitor picks a time before signing in, so the open times of one professional are public.
    // The path is `/slots` rather than `/professionals/{id}/slots` because that shape is
    // already taken by `/professionals/{profession}/{slug}`, which would match it first.
    Route::get('/slots', [SlotController::class, 'index']);
    // Published content only: news and health articles, help, FAQ, legal and partner pages, open jobs.
    Route::get('/articles', [PublicArticleController::class, 'index']);
    Route::get('/articles/{slug}', [PublicArticleController::class, 'show']);
    Route::get('/pages', [PublicPageController::class, 'index']);
    Route::get('/pages/{slug}', [PublicPageController::class, 'show']);
    Route::get('/job-openings', [PublicPageController::class, 'jobs']);
    Route::get('/job-openings/{slug}', [PublicPageController::class, 'job']);
});
