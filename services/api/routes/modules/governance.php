<?php

declare(strict_types=1);

use App\Modules\Governance\Assurance\Controllers\AssuranceReviewController;
use App\Modules\Governance\ClinicalSafety\Controllers\ClinicalSafetyCaseController;
use App\Modules\Governance\Complaints\Controllers\ComplaintController;
use App\Modules\Governance\Compliance\Controllers\ComplianceAssessmentController;
use App\Modules\Governance\Disputes\Controllers\DisputeController;
use App\Modules\Governance\IncidentManagement\Controllers\IncidentController;
use App\Modules\Governance\Policies\Controllers\GovernancePolicyController;
use App\Modules\Governance\QualityManagement\Controllers\QualityEventController;
use App\Modules\Governance\RiskManagement\Controllers\RiskRegisterController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:web', 'account.active', 'throttle:api', 'transactional'])->prefix('governance')->whereUuid('id')->group(function (): void {
    // The policies of the platform and of the workspaces.
    Route::get('/policies', [GovernancePolicyController::class, 'index']);
    Route::get('/policies/{id}', [GovernancePolicyController::class, 'show']);
    Route::post('/policies', [GovernancePolicyController::class, 'store']);
    Route::patch('/policies/{id}', [GovernancePolicyController::class, 'update']);
    Route::post('/policies/{id}/approve', [GovernancePolicyController::class, 'approve']);
    Route::post('/policies/{id}/retire', [GovernancePolicyController::class, 'retire']);

    // The quality events of a workspace, and the work they cause.
    Route::get('/quality-management', [QualityEventController::class, 'index']);
    Route::get('/quality-management/{id}', [QualityEventController::class, 'show']);
    Route::post('/quality-management', [QualityEventController::class, 'store']);
    Route::post('/quality-management/{id}/review', [QualityEventController::class, 'review']);
    Route::post('/quality-management/{id}/close', [QualityEventController::class, 'close']);
    Route::post('/quality-management/{id}/actions', [QualityEventController::class, 'storeAction']);
    Route::post('/quality-management/actions/{actionId}/complete', [QualityEventController::class, 'completeAction']);
    Route::post('/quality-management/actions/{actionId}/verify', [QualityEventController::class, 'verifyAction']);
    Route::post('/quality-management/actions/{actionId}/cancel', [QualityEventController::class, 'cancelAction']);

    // The risks a workspace has registered.
    Route::get('/risk-management', [RiskRegisterController::class, 'index']);
    Route::get('/risk-management/{id}', [RiskRegisterController::class, 'show']);
    Route::post('/risk-management', [RiskRegisterController::class, 'store']);
    Route::post('/risk-management/{id}/accept', [RiskRegisterController::class, 'accept']);
    Route::post('/risk-management/{id}/reduce', [RiskRegisterController::class, 'reduce']);
    Route::post('/risk-management/{id}/close', [RiskRegisterController::class, 'close']);

    // The incidents of a workspace.
    Route::get('/incident-management', [IncidentController::class, 'index']);
    Route::get('/incident-management/{id}', [IncidentController::class, 'show']);
    Route::post('/incident-management', [IncidentController::class, 'store']);
    Route::post('/incident-management/{id}/contain', [IncidentController::class, 'contain']);
    Route::post('/incident-management/{id}/close', [IncidentController::class, 'close']);
    Route::post('/incident-management/{id}/notify-authority', [IncidentController::class, 'notifyAuthority']);
    Route::post('/incident-management/{id}/notify-people', [IncidentController::class, 'notifyPeople']);

    // The complaints made against a workspace.
    Route::get('/complaints', [ComplaintController::class, 'index']);
    Route::get('/complaints/{id}', [ComplaintController::class, 'show']);
    Route::post('/complaints', [ComplaintController::class, 'store']);
    Route::post('/complaints/{id}/review', [ComplaintController::class, 'review']);
    Route::post('/complaints/{id}/answer', [ComplaintController::class, 'answer']);
    Route::post('/complaints/{id}/close', [ComplaintController::class, 'close']);

    // The disputes raised about a complaint, an invoice or a payment.
    Route::get('/disputes', [DisputeController::class, 'index']);
    Route::get('/disputes/{id}', [DisputeController::class, 'show']);
    Route::post('/disputes', [DisputeController::class, 'store']);
    Route::post('/disputes/{id}/review', [DisputeController::class, 'review']);
    Route::post('/disputes/{id}/resolve', [DisputeController::class, 'resolve']);
    Route::post('/disputes/{id}/reject', [DisputeController::class, 'reject']);

    // The clinical safety cases of a workspace.
    Route::get('/clinical-safety', [ClinicalSafetyCaseController::class, 'index']);
    Route::get('/clinical-safety/{id}', [ClinicalSafetyCaseController::class, 'show']);
    Route::post('/clinical-safety', [ClinicalSafetyCaseController::class, 'store']);
    Route::post('/clinical-safety/{id}/submit', [ClinicalSafetyCaseController::class, 'submit']);
    Route::post('/clinical-safety/{id}/approve', [ClinicalSafetyCaseController::class, 'approve']);
    Route::post('/clinical-safety/{id}/close', [ClinicalSafetyCaseController::class, 'close']);
});

// Assurance: assurance.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('governance/assurance')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [AssuranceReviewController::class, 'index']);
        Route::get('/{id}', [AssuranceReviewController::class, 'show']);
        Route::post('/', [AssuranceReviewController::class, 'store'])->middleware('transactional');
    });

// Compliance: compliance.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('governance/compliance')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [ComplianceAssessmentController::class, 'index']);
        Route::get('/{id}', [ComplianceAssessmentController::class, 'show']);
        Route::post('/', [ComplianceAssessmentController::class, 'store'])->middleware('transactional');
        Route::patch('/{id}', [ComplianceAssessmentController::class, 'update'])->middleware('transactional');
    });
