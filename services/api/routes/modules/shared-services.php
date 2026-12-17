<?php

declare(strict_types=1);

use App\Modules\SharedServices\Notifications\Controllers\NotificationController;
use App\Modules\SharedServices\Messaging\Controllers\MessageThreadController;
use App\Modules\SharedServices\Support\Controllers\SupportTicketController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:web', 'account.active', 'throttle:api'])->prefix('shared-services')->whereUuid('id')->group(function (): void {
    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::get('/notifications/{id}', [NotificationController::class, 'show']);
    Route::post('/notifications/{id}/read', [NotificationController::class, 'read'])->middleware('transactional');
    Route::get('/messaging', [MessageThreadController::class, 'index']);
    Route::get('/messaging/{id}', [MessageThreadController::class, 'show']);
    Route::post('/messaging', [MessageThreadController::class, 'store'])->middleware('transactional');
    Route::post('/messaging/{id}/reply', [MessageThreadController::class, 'reply'])->middleware('transactional');
    Route::get('/support', [SupportTicketController::class, 'index']);
    Route::get('/support/{id}', [SupportTicketController::class, 'show']);
    Route::post('/support', [SupportTicketController::class, 'store'])->middleware('transactional');
    Route::post('/support/{id}/reply', [SupportTicketController::class, 'reply'])->middleware('transactional');
});
