<?php

declare(strict_types=1);

use App\Modules\SharedServices\Communication\Controllers\CommunicationPreferenceController;
use App\Modules\SharedServices\Messaging\Controllers\MessageThreadController;
use App\Modules\SharedServices\Notifications\Controllers\NotificationController;
use App\Modules\SharedServices\Search\Controllers\SearchController;
use App\Modules\SharedServices\Support\Controllers\ContactMessageController;
use App\Modules\SharedServices\Support\Controllers\SupportTicketController;
use App\Modules\SharedServices\Webhooks\Controllers\WebhookDeliveryController;
use App\Modules\SharedServices\Webhooks\Controllers\WebhookSubscriptionController;
use App\Modules\SharedServices\Workflow\Controllers\WorkflowInstanceController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:web', 'account.active', 'throttle:api'])->prefix('shared-services')->whereUuid('id')->group(function (): void {
    Route::get('/search', SearchController::class);
    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::get('/notifications/{id}', [NotificationController::class, 'show']);
    Route::post('/notifications/{id}/read', [NotificationController::class, 'read'])->middleware('transactional');
});

// Public: five an hour from one address.
Route::post('/shared-services/support/contact-messages', [ContactMessageController::class, 'store'])->middleware(['throttle:5,60,contact:', 'transactional']);

Route::middleware(['auth:web', 'account.active', 'throttle:api', 'transactional'])->prefix('shared-services')->whereUuid(['id', 'messageId'])->group(function (): void {
    Route::get('/communication', [CommunicationPreferenceController::class, 'index']);
    Route::get('/communication/{id}', [CommunicationPreferenceController::class, 'show']);
    Route::post('/communication', [CommunicationPreferenceController::class, 'store']);

    Route::get('/messaging', [MessageThreadController::class, 'index']);
    Route::get('/messaging/{id}', [MessageThreadController::class, 'show']);
    Route::post('/messaging', [MessageThreadController::class, 'store']);
    Route::post('/messaging/{id}/close', [MessageThreadController::class, 'close']);
    Route::post('/messaging/{id}/leave', [MessageThreadController::class, 'leave']);
    Route::get('/messaging/{id}/messages', [MessageThreadController::class, 'messages']);
    Route::post('/messaging/{id}/messages', [MessageThreadController::class, 'send']);
    Route::post('/messaging/{id}/reply', [MessageThreadController::class, 'send']);

    Route::get('/support/contact-messages', [ContactMessageController::class, 'index']);
    Route::post('/support/contact-messages/{messageId}/handle', [ContactMessageController::class, 'handle']);
    Route::get('/support', [SupportTicketController::class, 'index']);
    Route::get('/support/{id}', [SupportTicketController::class, 'show']);
    Route::post('/support', [SupportTicketController::class, 'store']);
    Route::post('/support/{id}/escalate', [SupportTicketController::class, 'escalate']);
    Route::post('/support/{id}/resolve', [SupportTicketController::class, 'resolve']);
    Route::post('/support/{id}/close', [SupportTicketController::class, 'close']);
    Route::post('/support/{id}/messages', [SupportTicketController::class, 'message']);
    Route::post('/support/{id}/reply', [SupportTicketController::class, 'message']);
});

// Webhooks: webhooks.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('shared-services/webhooks')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [WebhookSubscriptionController::class, 'index']);
        Route::get('/deliveries', [WebhookDeliveryController::class, 'index']);
        Route::get('/deliveries/{id}', [WebhookDeliveryController::class, 'show']);
        Route::post('/deliveries/{id}/retry', [WebhookDeliveryController::class, 'retry'])->middleware('transactional');
        Route::get('/{id}', [WebhookSubscriptionController::class, 'show']);
        Route::post('/', [WebhookSubscriptionController::class, 'store'])->middleware('transactional');
        Route::post('/{id}/disable', [WebhookSubscriptionController::class, 'disable'])->middleware('transactional');
        Route::post('/{id}/enable', [WebhookSubscriptionController::class, 'enable'])->middleware('transactional');
        Route::post('/{id}/rotate-secret', [WebhookSubscriptionController::class, 'rotateSecret'])->middleware('transactional');
    });

// Workflow: workflow.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('shared-services/workflow')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [WorkflowInstanceController::class, 'index']);
        Route::get('/{id}', [WorkflowInstanceController::class, 'show']);
        Route::post('/', [WorkflowInstanceController::class, 'store'])->middleware('transactional');
        Route::post('/{id}/cancel', [WorkflowInstanceController::class, 'cancel'])->middleware('transactional');
        Route::post('/{id}/steps/{stepId}/complete', [WorkflowInstanceController::class, 'completeStep'])->whereUuid('stepId')->middleware('transactional');
    });
