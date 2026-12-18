<?php

use App\Modules\Clinical\ClinicalDecisionSupport\Controllers\ClinicalDecisionReviewController;
use App\Modules\Governance\AIGovernance\Controllers\AiGovernanceController;
use App\Modules\Intelligence\AIFeedback\Controllers\AiFeedbackController;
use App\Modules\Intelligence\AISettings\Controllers\AiSettingController;
use App\Modules\Intelligence\AIUsage\Controllers\AiUsageEventController;
use App\Modules\Intelligence\Assistance\Controllers\FictionalAssistantController;
use App\Modules\Intelligence\AssistedWorkflows\Controllers\SyntheticWorkflowController;
use App\Modules\Intelligence\Conversations\Controllers\AiConversationController;
use App\Modules\Intelligence\KnowledgeAccess\Controllers\KnowledgeSourceController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:web', 'account.active', 'throttle:api'])->prefix('intelligence/assisted-workflows')->controller(SyntheticWorkflowController::class)->group(function (): void {
    Route::get('/', 'index');
    Route::get('/{id}', 'show')->whereUuid('id');
    Route::post('/', 'run');
});

Route::middleware(['auth:web', 'account.active', 'throttle:api'])->whereUuid('id')->controller(AiGovernanceController::class)->group(function (): void {
    Route::get('governance/ai-governance', 'reviews');
    Route::get('governance/ai-governance/{id}', 'review');
    Route::post('governance/ai-governance', 'record');
});

Route::middleware(['auth:web', 'account.active', 'throttle:api'])->whereUuid('id')->controller(AiSettingController::class)->group(function (): void {
    Route::get('intelligence/ai-settings', 'settings');
    Route::get('intelligence/ai-settings/{id}', 'setting');
    Route::post('intelligence/ai-settings', 'create');
    Route::patch('intelligence/ai-settings/{id}', 'update');
});

Route::middleware(['auth:web', 'account.active', 'throttle:api'])->whereUuid('id')->controller(ClinicalDecisionReviewController::class)->group(function (): void {
    Route::get('clinical/clinical-decision-support', 'index');
    Route::get('clinical/clinical-decision-support/{id}', 'show');
});

Route::middleware(['auth:web', 'account.active', 'throttle:api'])->whereUuid('id')->controller(AiConversationController::class)->group(function (): void {
    Route::get('intelligence/conversations', 'index');
    Route::get('intelligence/conversations/{id}', 'show');
    Route::post('intelligence/conversations', 'store');
});

Route::middleware(['auth:web', 'account.active', 'throttle:api'])->whereUuid('id')->controller(KnowledgeSourceController::class)->group(function (): void {
    Route::get('intelligence/knowledge-access', 'index');
    Route::get('intelligence/knowledge-access/{id}', 'show');
    Route::post('intelligence/knowledge-access', 'store');
});

Route::middleware(['auth:web', 'account.active', 'throttle:api'])->whereUuid('id')->controller(AiFeedbackController::class)->group(function (): void {
    Route::get('intelligence/ai-feedback', 'index');
    Route::get('intelligence/ai-feedback/{id}', 'show');
    Route::post('intelligence/ai-feedback', 'store');
});

Route::middleware(['auth:web', 'account.active', 'throttle:api'])->whereUuid('id')->controller(AiUsageEventController::class)->group(function (): void {
    Route::get('intelligence/ai-usage', 'index');
    Route::get('intelligence/ai-usage/{id}', 'show');
});

Route::middleware(['auth:web', 'account.active', 'throttle:api'])->whereUuid('id')->controller(FictionalAssistantController::class)->group(function (): void {
    Route::post('assistance/messages', 'create')->defaults('kind', 'assistant');
    Route::post('assistance/explain-report', 'create')->defaults('kind', 'explain_report');
    Route::post('assistance/summarize-records', 'create')->defaults('kind', 'summarization');
});
