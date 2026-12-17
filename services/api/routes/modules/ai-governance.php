<?php

use App\Modules\Governance\AIGovernance\Controllers\AiGovernanceController;
use App\Modules\Intelligence\Assistance\Controllers\FictionalAssistantController;
use App\Modules\Intelligence\AssistedWorkflows\Controllers\SyntheticWorkflowController;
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
    Route::get('intelligence/ai-settings', 'settings');
    Route::get('intelligence/ai-settings/{id}', 'setting');
    Route::post('intelligence/ai-settings', 'create');
    Route::patch('intelligence/ai-settings/{id}', 'update');
});

Route::middleware(['auth:web', 'account.active', 'throttle:api'])->whereUuid('id')->controller(FictionalAssistantController::class)->group(function (): void {
    Route::get('clinical/clinical-decision-support', 'index')->defaults('kind', 'clinical_intelligence');
    Route::get('clinical/clinical-decision-support/{id}', 'show')->defaults('kind', 'clinical_intelligence');
    Route::get('intelligence/conversations', 'index')->defaults('kind', 'assistant');
    Route::get('intelligence/conversations/{id}', 'show')->defaults('kind', 'assistant');
    Route::post('intelligence/conversations', 'create')->defaults('kind', 'assistant');
    Route::get('intelligence/knowledge-access', 'index')->defaults('kind', 'knowledge');
    Route::get('intelligence/knowledge-access/{id}', 'show')->defaults('kind', 'knowledge');
    Route::post('intelligence/knowledge-access', 'create')->defaults('kind', 'knowledge');
    Route::get('intelligence/ai-feedback', 'index')->defaults('kind', 'feedback');
    Route::get('intelligence/ai-feedback/{id}', 'show')->defaults('kind', 'feedback');
    Route::post('intelligence/ai-feedback', 'feedback')->defaults('kind', 'feedback');
    Route::get('intelligence/ai-usage', 'index')->defaults('kind', 'usage');
    Route::get('intelligence/ai-usage/{id}', 'show')->defaults('kind', 'usage');
    Route::post('assistance/messages', 'create')->defaults('kind', 'assistant');
    Route::post('assistance/explain-report', 'create')->defaults('kind', 'explain_report');
    Route::post('assistance/summarize-records', 'create')->defaults('kind', 'summarization');
});
