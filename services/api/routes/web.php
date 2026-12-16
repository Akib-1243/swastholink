<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'service' => 'swastholink-api',
        'status' => 'ok',
    ]);
});

Route::prefix('api/v1')->group(function (): void {
    require __DIR__.'/modules/analytics.php';
    require __DIR__.'/modules/medication-management.php';
    require __DIR__.'/modules/care-delivery.php';
    require __DIR__.'/modules/platform.php';
    require __DIR__.'/modules/healthcare-network.php';
    require __DIR__.'/modules/healthcare-access.php';
    require __DIR__.'/modules/diagnostics.php';
    require __DIR__.'/modules/privacy.php';
    require __DIR__.'/modules/clinical.php';
    require __DIR__.'/modules/personal-health.php';
    require __DIR__.'/modules/interoperability.php';
});
