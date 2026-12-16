<?php

declare(strict_types=1);

use App\Modules\SharedServices\Notifications\Controllers\NotificationController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:web', 'account.active', 'throttle:api'])->prefix('shared-services')->whereUuid('id')->group(function (): void {
    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::get('/notifications/{id}', [NotificationController::class, 'show']);
    Route::post('/notifications/{id}/read', [NotificationController::class, 'read'])->middleware('transactional');
});
