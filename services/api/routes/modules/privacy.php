<?php

use App\Modules\Privacy\ConsentManagement\Controllers\ConsentController;
use App\Modules\Privacy\RecordSharing\Controllers\ShareLinkController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:web', 'account.active', 'throttle:api'])->whereUuid('id')->group(function (): void {
    Route::get('/consents', [ConsentController::class, 'index']);
    Route::get('/consents/{id}', [ConsentController::class, 'show']);
    Route::post('/consents', [ConsentController::class, 'store'])->middleware(['fresh', 'transactional']);
    // Stopping access must never wait for a password.
    Route::post('/consents/{id}/deny', [ConsentController::class, 'deny'])->middleware('transactional');
    Route::post('/consents/{id}/revoke', [ConsentController::class, 'revoke'])->middleware('transactional');

    Route::get('/record-shares', [ShareLinkController::class, 'index']);
    Route::get('/record-shares/{id}', [ShareLinkController::class, 'show']);
    Route::post('/record-shares', [ShareLinkController::class, 'store'])->middleware('transactional');
    Route::post('/record-shares/{id}/revoke', [ShareLinkController::class, 'revoke'])->middleware('transactional');
    Route::post('/record-shares/resolve', [ShareLinkController::class, 'resolve'])->middleware('transactional');
});
