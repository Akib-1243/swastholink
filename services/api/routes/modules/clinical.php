<?php

use App\Modules\Clinical\Allergies\Controllers\AllergyController;
use App\Modules\Clinical\CarePlans\Controllers\CarePlanController;
use App\Modules\Clinical\ClinicalDecisionSupport\Controllers\ClinicalDecisionReviewController;
use App\Modules\Clinical\ClinicalDocuments\Controllers\ClinicalDocumentController;
use App\Modules\Clinical\ClinicalNotes\Controllers\ClinicalNoteController;
use App\Modules\Clinical\Conditions\Controllers\ConditionController;
use App\Modules\Clinical\Diagnoses\Controllers\DiagnosisController;
use App\Modules\Clinical\Encounters\Controllers\EncounterController;
use App\Modules\Clinical\Immunizations\Controllers\ImmunizationController;
use App\Modules\Clinical\Observations\Controllers\ObservationController;
use App\Modules\Clinical\PatientRecords\Controllers\PatientRecordController;
use App\Modules\Clinical\Procedures\Controllers\ProcedureController;
use App\Modules\Clinical\Referrals\Controllers\ReferralController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:web', 'account.active', 'throttle:api'])->whereUuid('id')->group(function (): void {
    Route::get('/patient-records', [PatientRecordController::class, 'index']);
    Route::get('/patient-records/{id}', [PatientRecordController::class, 'show']);
    Route::post('/patient-records', [PatientRecordController::class, 'store'])->middleware('transactional');
    Route::post('/patient-records/{id}/amendments', [PatientRecordController::class, 'amend'])->middleware('transactional');
    Route::post('/patient-records/{id}/sign', [PatientRecordController::class, 'sign'])->middleware('transactional');

    Route::get('/encounters', [EncounterController::class, 'index']);
    Route::get('/encounters/{id}', [EncounterController::class, 'show']);
    Route::post('/encounters', [EncounterController::class, 'store'])->middleware('transactional');
    Route::post('/encounters/{id}/complete', [EncounterController::class, 'complete'])->middleware('transactional');
    Route::post('/encounters/{id}/amendments', [EncounterController::class, 'amend'])->middleware('transactional');

    Route::get('/clinical-notes', [ClinicalNoteController::class, 'index']);
    Route::get('/clinical-notes/{id}', [ClinicalNoteController::class, 'show']);
    Route::post('/clinical-notes', [ClinicalNoteController::class, 'store'])->middleware('transactional');
    Route::post('/clinical-notes/{id}/amendments', [ClinicalNoteController::class, 'amend'])->middleware('transactional');

    Route::get('/diagnoses', [DiagnosisController::class, 'index']);
    Route::get('/diagnoses/{id}', [DiagnosisController::class, 'show']);
    Route::post('/diagnoses', [DiagnosisController::class, 'store'])->middleware('transactional');
    Route::post('/diagnoses/{id}/amendments', [DiagnosisController::class, 'amend'])->middleware('transactional');

    Route::get('/allergies', [AllergyController::class, 'index']);
    Route::get('/allergies/{id}', [AllergyController::class, 'show']);
    Route::post('/allergies', [AllergyController::class, 'store'])->middleware('transactional');
    Route::post('/allergies/{id}/amendments', [AllergyController::class, 'amend'])->middleware('transactional');

    Route::get('/observations', [ObservationController::class, 'index']);
    Route::get('/observations/{id}', [ObservationController::class, 'show']);
    Route::post('/observations', [ObservationController::class, 'store'])->middleware('transactional');
    Route::post('/observations/{id}/amendments', [ObservationController::class, 'amend'])->middleware('transactional');

    Route::prefix('clinical')->group(function (): void {
        Route::get('/clinical-documents', [ClinicalDocumentController::class, 'index']);
        Route::get('/clinical-documents/{id}', [ClinicalDocumentController::class, 'show']);
        Route::post('/clinical-documents', [ClinicalDocumentController::class, 'store'])->middleware('transactional');
        Route::post('/clinical-documents/{id}/amendments', [ClinicalDocumentController::class, 'amend'])->middleware('transactional');

        Route::get('/conditions', [ConditionController::class, 'index']);
        Route::get('/conditions/{id}', [ConditionController::class, 'show']);
        Route::post('/conditions', [ConditionController::class, 'store'])->middleware('transactional');
        Route::post('/conditions/{id}/amendments', [ConditionController::class, 'amend'])->middleware('transactional');

        Route::get('/procedures', [ProcedureController::class, 'index']);
        Route::get('/procedures/{id}', [ProcedureController::class, 'show']);
        Route::post('/procedures', [ProcedureController::class, 'store'])->middleware('transactional');
        Route::post('/procedures/{id}/amendments', [ProcedureController::class, 'amend'])->middleware('transactional');

        Route::get('/immunizations', [ImmunizationController::class, 'index']);
        Route::get('/immunizations/{id}', [ImmunizationController::class, 'show']);
        Route::post('/immunizations', [ImmunizationController::class, 'store'])->middleware('transactional');
        Route::post('/immunizations/{id}/amendments', [ImmunizationController::class, 'amend'])->middleware('transactional');

        Route::get('/care-plans', [CarePlanController::class, 'index']);
        Route::get('/care-plans/{id}', [CarePlanController::class, 'show']);
        Route::post('/care-plans', [CarePlanController::class, 'store'])->middleware('transactional');
        Route::post('/care-plans/{id}/amendments', [CarePlanController::class, 'amend'])->middleware('transactional');
        Route::post('/care-plans/{id}/activate', [CarePlanController::class, 'activate'])->middleware('transactional');
        Route::post('/care-plans/{id}/hold', [CarePlanController::class, 'hold'])->middleware('transactional');
        Route::post('/care-plans/{id}/complete', [CarePlanController::class, 'complete'])->middleware('transactional');
        Route::post('/care-plans/{id}/cancel', [CarePlanController::class, 'cancel'])->middleware('transactional');

        Route::get('/referrals', [ReferralController::class, 'index']);
        Route::get('/referrals/{id}', [ReferralController::class, 'show']);
        Route::post('/referrals', [ReferralController::class, 'store'])->middleware('transactional');
        Route::post('/referrals/{id}/accept', [ReferralController::class, 'accept'])->middleware('transactional');
        Route::post('/referrals/{id}/decline', [ReferralController::class, 'decline'])->middleware('transactional');
        Route::post('/referrals/{id}/complete', [ReferralController::class, 'complete'])->middleware('transactional');
        Route::post('/referrals/{id}/cancel', [ReferralController::class, 'cancel'])->middleware('transactional');

        Route::post('/clinical-decision-support/{id}/accept', [ClinicalDecisionReviewController::class, 'accept'])->middleware('transactional');
        Route::post('/clinical-decision-support/{id}/reject', [ClinicalDecisionReviewController::class, 'reject'])->middleware('transactional');
    });
});
