<?php

declare(strict_types=1);

use App\Modules\Intelligence\AssistedTasks\Controllers\AiTaskController;
use App\Modules\Intelligence\AssistedWorkflows\Controllers\AiWorkflowController;
use App\Modules\Intelligence\Conversations\Controllers\AiConversationController;
use App\Modules\Intelligence\KnowledgeAccess\Controllers\KnowledgeSourceController;
use Illuminate\Support\Facades\Route;

/**
 * The owner-approved Intelligence state changes.
 *
 * The list, read and create surfaces of these modules are still under contract
 * review and keep the routes they already have in ai-governance.php and
 * intelligence-documents.php. Only the state changes are served here.
 */
Route::middleware(['auth:web', 'account.active', 'throttle:api', 'transactional'])->prefix('intelligence')->whereUuid('id')->group(function (): void {
    // The conversation a person is having with the assistant.
    Route::post('/conversations/{id}/archive', [AiConversationController::class, 'archive']);

    // The task the assistant proposes for a person to do.
    Route::post('/assisted-tasks/{id}/accept', [AiTaskController::class, 'accept']);
    Route::post('/assisted-tasks/{id}/reject', [AiTaskController::class, 'reject']);
    Route::post('/assisted-tasks/{id}/complete', [AiTaskController::class, 'complete']);

    // The workflow the assistant may follow.
    Route::post('/assisted-workflows/{id}/approve', [AiWorkflowController::class, 'approve']);
    Route::post('/assisted-workflows/{id}/retire', [AiWorkflowController::class, 'retire']);

    // The document the assistant may rely on.
    Route::post('/knowledge-access/{id}/approve', [KnowledgeSourceController::class, 'approve']);
    Route::post('/knowledge-access/{id}/retire', [KnowledgeSourceController::class, 'retire']);
});
