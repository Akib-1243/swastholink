<?php

use App\Http\Controllers\HealthCheckController;
use App\Modules\Intelligence\Assistance\Contracts\IntelligenceGateway;
use Illuminate\Support\Facades\Route;

Route::get('/health', [HealthCheckController::class, 'health']);
Route::get('/health/live', [HealthCheckController::class, 'live']);
Route::get('/health/ready', [HealthCheckController::class, 'ready']);
// No business routes enabled.

Route::get('/health/ai', function () {
    $probe = config('intelligence.probe_token');
    $service = config('intelligence.token');
    abort_unless(is_string($probe) && trim($probe) !== '' && (! is_string($service) || ! hash_equals($service, $probe)) && hash_equals($probe, (string) request()->bearerToken()), 401);
    $ok = app(IntelligenceGateway::class)->health(request()->attributes->get('request_id'));

    return response()->json(['status' => $ok ? 'ok' : 'unavailable'], $ok ? 200 : 503);
})->middleware('throttle:10,1');

Route::prefix('v1')->group(function (): void {
    Route::get('/health', [HealthCheckController::class, 'health']);
    require __DIR__.'/modules/interoperability.php';
    require __DIR__.'/modules/shared-services.php';
    require __DIR__.'/modules/analytics.php';
    require __DIR__.'/modules/privacy.php';
    require __DIR__.'/modules/intelligence.php';
    require __DIR__.'/modules/healthcare-access.php';
    require __DIR__.'/modules/medication-management.php';
    require __DIR__.'/modules/diagnostics.php';
    require __DIR__.'/modules/care-delivery.php';
    require __DIR__.'/modules/clinical.php';
    require __DIR__.'/modules/personal-health.php';
    require __DIR__.'/modules/healthcare-network.php';
    // Platform browser-session routes live in routes/modules/platform.php and are mounted under web middleware in routes/web.php.
});
