<?php

use App\Modules\Clinical\Allergies\Controllers\AllergyController;
use App\Modules\Clinical\CarePlans\Controllers\CarePlanController;
use App\Modules\Clinical\ClinicalNotes\Controllers\ClinicalNoteController;
use App\Modules\Clinical\Conditions\Controllers\ConditionController;
use App\Modules\Clinical\Diagnoses\Controllers\DiagnosisController;
use App\Modules\Clinical\Encounters\Controllers\EncounterController;
use App\Modules\Clinical\Immunizations\Controllers\ImmunizationController;
use App\Modules\Clinical\Observations\Controllers\ObservationController;
use App\Modules\Clinical\PatientRecords\Controllers\PatientRecordController;
use App\Modules\Clinical\Procedures\Controllers\ProcedureController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:web', 'account.active', 'throttle:api'])->whereUuid('id')->group(function (): void {
    Route::get('/patient-records', [PatientRecordController::class, 'index']);
    Route::get('/patient-records/{id}', [PatientRecordController::class, 'show']);
    Route::post('/patient-records', [PatientRecordController::class, 'store'])->middleware('transactional');
    Route::post('/patient-records/{id}/amendments', [PatientRecordController::class, 'amend'])->middleware('transactional');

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

    Route::get('/clinical/conditions', [ConditionController::class, 'index']);
    Route::get('/clinical/conditions/{id}', [ConditionController::class, 'show']);
    Route::post('/clinical/conditions', [ConditionController::class, 'store'])->middleware('transactional');
    Route::post('/clinical/conditions/{id}/amendments', [ConditionController::class, 'amend'])->middleware('transactional');

    Route::get('/clinical/procedures', [ProcedureController::class, 'index']);
    Route::get('/clinical/procedures/{id}', [ProcedureController::class, 'show']);
    Route::post('/clinical/procedures', [ProcedureController::class, 'store'])->middleware('transactional');
    Route::post('/clinical/procedures/{id}/amendments', [ProcedureController::class, 'amend'])->middleware('transactional');

    Route::get('/clinical/immunizations', [ImmunizationController::class, 'index']);
    Route::get('/clinical/immunizations/{id}', [ImmunizationController::class, 'show']);
    Route::post('/clinical/immunizations', [ImmunizationController::class, 'store'])->middleware('transactional');
    Route::post('/clinical/immunizations/{id}/amendments', [ImmunizationController::class, 'amend'])->middleware('transactional');

    Route::get('/clinical/care-plans', [CarePlanController::class, 'index']);
    Route::get('/clinical/care-plans/{id}', [CarePlanController::class, 'show']);
    Route::post('/clinical/care-plans', [CarePlanController::class, 'store'])->middleware('transactional');
});
