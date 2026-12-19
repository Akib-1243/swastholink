<?php

use App\Modules\ContentManagement\Media\Controllers\MediaAssetController;
use App\Modules\SharedServices\DocumentManagement\Controllers\DocumentController;
use App\Modules\SharedServices\DocumentManagement\Controllers\DocumentDownloadController;
use App\Modules\SharedServices\DocumentManagement\Controllers\DocumentUploadController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'service' => 'swastholink-api',
        'status' => 'ok',
    ]);
});

Route::prefix('api/v1')->group(function (): void {
    Route::middleware(['auth:web', 'account.active', 'throttle:api'])->prefix('documents')->whereUuid('id')->group(function (): void {
        Route::get('/', [DocumentController::class, 'index']);
        Route::post('/', DocumentUploadController::class);
        Route::get('/{id}', [DocumentController::class, 'show']);
        Route::get('/{id}/download', DocumentDownloadController::class);
        Route::post('/{id}/archive', [DocumentController::class, 'archive']);
    });
    // Turning an uploaded, scanned picture into a publishable media asset.
    Route::middleware(['auth:web', 'account.active', 'throttle:api'])->prefix('media-assets')->whereUuid('id')->group(function (): void {
        Route::get('/', [MediaAssetController::class, 'index']);
        Route::post('/uploads', [MediaAssetController::class, 'upload']);
        Route::post('/', [MediaAssetController::class, 'store']);
        Route::post('/{id}/publish', [MediaAssetController::class, 'publish']);
        Route::post('/{id}/archive', [MediaAssetController::class, 'archive']);
        Route::post('/{id}/attach', [MediaAssetController::class, 'attach']);
    });
    require __DIR__.'/modules/analytics.php';
    require __DIR__.'/modules/medication-management.php';
    require __DIR__.'/modules/care-delivery.php';
    require __DIR__.'/modules/platform.php';
    require __DIR__.'/modules/healthcare-network.php';
    require __DIR__.'/modules/healthcare-access.php';
    require __DIR__.'/modules/diagnostics.php';
    require __DIR__.'/modules/privacy.php';
    require __DIR__.'/modules/ai-governance.php';
    require __DIR__.'/modules/intelligence-documents.php';
    require __DIR__.'/modules/intelligence-state-changes.php';
    require __DIR__.'/modules/supply-chain.php';
    require __DIR__.'/modules/clinical.php';
    require __DIR__.'/modules/personal-health.php';
    require __DIR__.'/modules/finance.php';
    require __DIR__.'/modules/interoperability.php';
    require __DIR__.'/modules/shared-services.php';
    require __DIR__.'/modules/governance.php';
    require __DIR__.'/modules/healthcare-operations.php';
    require __DIR__.'/modules/medical-response.php';
    require __DIR__.'/modules/content-management.php';
});
