<?php

use App\Http\Controllers\HealthCheckController;
use App\Modules\ContentManagement\Media\Controllers\MediaAssetController;
use App\Modules\Finance\Payments\Controllers\PaymentProviderEventController;
use App\Modules\Intelligence\Assistance\Contracts\IntelligenceGateway;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

Route::view('/docs', 'swagger', [
    'specRoute' => 'docs.public.openapi',
    'allowRequests' => true,
]);

Route::get('/openapi.json', static function (): BinaryFileResponse {
    return response()->file(resource_path('public.openapi.json'), ['Content-Type' => 'application/json']);
})->name('docs.public.openapi');

Route::get('/health', [HealthCheckController::class, 'health']);
Route::get('/health/live', [HealthCheckController::class, 'live']);
Route::get('/health/ready', [HealthCheckController::class, 'ready']);

Route::get('/health/ai', function () {
    $probe = config('intelligence.probe_token');
    $service = config('intelligence.token');
    abort_unless(is_string($probe) && trim($probe) !== '' && (! is_string($service) || ! hash_equals($service, $probe)) && hash_equals($probe, (string) request()->bearerToken()), 401);
    $ok = app(IntelligenceGateway::class)->health(request()->attributes->get('request_id'));

    return response()->json(['status' => $ok ? 'ok' : 'unavailable'], $ok ? 200 : 503);
})->middleware('throttle:10,1');

Route::prefix('v1')->group(function (): void {
    Route::get('/health', [HealthCheckController::class, 'health']);
    // A published picture is public and cacheable, so it is served without a
    // session: a directory page must render its images for a signed-out visitor.
    Route::get('/media/{id}', [MediaAssetController::class, 'show'])
        ->whereUuid('id')->middleware('throttle:discovery');
    // A payment gateway's signed callback: no session, the signature is the only way in.
    Route::post('/finance/payments/provider-events', [PaymentProviderEventController::class, 'store'])->middleware('throttle:exchange');
    require __DIR__.'/modules/exchange-ingress.php';
    require __DIR__.'/modules/intelligence.php';
    require __DIR__.'/modules/discovery.php';
    // Browser-session routes (platform, healthcare-network, healthcare-access, diagnostics, privacy, clinical, personal-health, interoperability, shared-services) are mounted under web middleware in routes/web.php.
});
