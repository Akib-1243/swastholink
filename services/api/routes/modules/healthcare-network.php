<?php

use App\Modules\HealthcareNetwork\HealthcareDirectory\Controllers\HealthcareDirectoryController;
use App\Modules\HealthcareNetwork\HealthcareFacilities\Controllers\FacilityController;
use App\Modules\HealthcareNetwork\HealthcareOrganizations\Controllers\ProviderProfileController;
use App\Modules\HealthcareNetwork\OrganizationTypes\Controllers\OrganizationTypeController;
use App\Modules\HealthcareNetwork\PatientConnections\Controllers\ConnectionController;
use App\Modules\HealthcareNetwork\Patients\Controllers\PatientController;
use App\Modules\HealthcareNetwork\Patients\Controllers\PatientIdentifierController;
use App\Modules\HealthcareNetwork\Patients\Controllers\PatientPhotoController;
use App\Modules\HealthcareNetwork\ProfessionalCredentials\Controllers\CredentialController;
use App\Modules\HealthcareNetwork\ProfessionalPractice\Controllers\ProfessionalPracticeController;
use App\Modules\HealthcareNetwork\Professionals\Controllers\ProfessionalController;
use App\Modules\HealthcareNetwork\ProfessionalScopes\Controllers\ProfessionalScopeController;
use App\Modules\HealthcareNetwork\Professions\Controllers\ProfessionController;
use App\Modules\HealthcareNetwork\Providers\Controllers\ProviderProfileController as WorkspaceProfileController;
use App\Modules\HealthcareNetwork\Specialties\Controllers\SpecialtyController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:web', 'account.active', 'throttle:api'])->whereUuid('id')->group(function (): void {
    Route::get('/patients', [PatientController::class, 'index']);
    Route::get('/patients/{id}', [PatientController::class, 'show']);
    Route::post('/patients', [PatientController::class, 'store'])->middleware('transactional');
    Route::patch('/patients/{id}', [PatientController::class, 'update'])->middleware('transactional');

    Route::get('/patients/{id}/photo', [PatientPhotoController::class, 'show'])->middleware('transactional');
    Route::post('/patients/{id}/photo', [PatientPhotoController::class, 'store']);
    Route::delete('/patients/{id}/photo', [PatientPhotoController::class, 'destroy']);

    Route::get('/patients/{id}/identifiers', [PatientIdentifierController::class, 'index']);
    Route::post('/patients/{id}/identifiers', [PatientIdentifierController::class, 'store'])->middleware('transactional');
    Route::get('/patients/{id}/identifiers/{identifierId}/reveal', [PatientIdentifierController::class, 'reveal'])->whereUuid('identifierId');
    Route::post('/patients/{id}/identifiers/{identifierId}/retire', [PatientIdentifierController::class, 'retire'])->middleware('transactional')->whereUuid('identifierId');
    Route::post('/patients/{id}/identifiers/{identifierId}/verify', [PatientIdentifierController::class, 'verify'])->middleware('transactional')->whereUuid('identifierId');

    Route::get('/patient-connections', [ConnectionController::class, 'index']);
    Route::get('/patient-connections/{id}', [ConnectionController::class, 'show']);
    Route::middleware('transactional')->group(function (): void {
        Route::post('/patient-connections', [ConnectionController::class, 'store']);
        Route::post('/patient-connections/{id}/accept', [ConnectionController::class, 'accept']);
        Route::post('/patient-connections/{id}/reject', [ConnectionController::class, 'reject']);
        Route::post('/patient-connections/{id}/disconnect', [ConnectionController::class, 'disconnect']);
    });

    Route::get('/specialties', [SpecialtyController::class, 'index']);
    Route::get('/specialties/{id}', [SpecialtyController::class, 'show']);
    Route::post('/specialties', [SpecialtyController::class, 'store'])->middleware(['fresh', 'transactional']);
    Route::patch('/specialties/{id}', [SpecialtyController::class, 'update'])->middleware(['fresh', 'transactional']);

    Route::get('/professionals', [ProfessionalController::class, 'index']);
    Route::get('/professionals/{id}', [ProfessionalController::class, 'show']);
    Route::post('/professionals', [ProfessionalController::class, 'store'])->middleware('transactional');
    Route::patch('/professionals/{id}', [ProfessionalController::class, 'update'])->middleware('transactional');
    Route::post('/professionals/{id}/suspend', [ProfessionalController::class, 'transition'])->middleware('transactional')->name('professionals.suspend');
    Route::post('/professionals/{id}/restore', [ProfessionalController::class, 'transition'])->middleware('transactional')->name('professionals.restore');

    Route::get('/professional-credentials', [CredentialController::class, 'index']);
    Route::get('/professional-credentials/{id}', [CredentialController::class, 'show']);
    Route::post('/professional-credentials', [CredentialController::class, 'store'])->middleware('transactional');
    Route::post('/professional-credentials/{id}/submit', [CredentialController::class, 'submit'])->middleware('transactional');

    Route::get('/healthcare-organizations', [ProviderProfileController::class, 'index']);
    Route::get('/healthcare-organizations/{id}', [ProviderProfileController::class, 'show']);
    Route::post('/healthcare-organizations', [ProviderProfileController::class, 'store'])->middleware(['fresh', 'transactional']);
    Route::patch('/healthcare-organizations/{id}', [ProviderProfileController::class, 'update'])->middleware(['fresh', 'transactional']);

    Route::get('/healthcare-facilities', [FacilityController::class, 'index']);
    Route::get('/healthcare-facilities/{id}', [FacilityController::class, 'show']);
    Route::post('/healthcare-facilities', [FacilityController::class, 'store'])->middleware(['fresh', 'transactional']);
    Route::patch('/healthcare-facilities/{id}', [FacilityController::class, 'update'])->middleware(['fresh', 'transactional']);

    Route::get('/healthcare-network/professions', [ProfessionController::class, 'index']);
    Route::get('/healthcare-network/professions/{id}', [ProfessionController::class, 'show']);
    Route::post('/healthcare-network/professions', [ProfessionController::class, 'store'])->middleware(['fresh', 'transactional']);
    Route::patch('/healthcare-network/professions/{id}', [ProfessionController::class, 'update'])->middleware(['fresh', 'transactional']);

    Route::get('/healthcare-network/organization-types', [OrganizationTypeController::class, 'index']);
    Route::get('/healthcare-network/organization-types/{id}', [OrganizationTypeController::class, 'show']);
    Route::post('/healthcare-network/organization-types', [OrganizationTypeController::class, 'store'])->middleware(['fresh', 'transactional']);
    Route::patch('/healthcare-network/organization-types/{id}', [OrganizationTypeController::class, 'update'])->middleware(['fresh', 'transactional']);

    Route::get('/healthcare-network/professional-scopes', [ProfessionalScopeController::class, 'index']);
    Route::get('/healthcare-network/professional-scopes/{id}', [ProfessionalScopeController::class, 'show']);
    Route::post('/healthcare-network/professional-scopes', [ProfessionalScopeController::class, 'store'])->middleware(['fresh', 'transactional']);
    Route::patch('/healthcare-network/professional-scopes/{id}', [ProfessionalScopeController::class, 'update'])->middleware(['fresh', 'transactional']);

    Route::get('/healthcare-network/professional-practice', [ProfessionalPracticeController::class, 'index']);
    Route::get('/healthcare-network/professional-practice/{id}', [ProfessionalPracticeController::class, 'show']);
    Route::post('/healthcare-network/professional-practice', [ProfessionalPracticeController::class, 'store'])->middleware('transactional');
    Route::patch('/healthcare-network/professional-practice/{id}', [ProfessionalPracticeController::class, 'update'])->middleware('transactional');

    Route::get('/healthcare-network/providers', [WorkspaceProfileController::class, 'index']);
    Route::get('/healthcare-network/providers/{id}', [WorkspaceProfileController::class, 'show']);
    Route::post('/healthcare-network/providers', [WorkspaceProfileController::class, 'store'])->middleware(['fresh', 'transactional']);
    Route::patch('/healthcare-network/providers/{id}', [WorkspaceProfileController::class, 'update'])->middleware(['fresh', 'transactional']);

    Route::get('/healthcare-network/healthcare-directory', [HealthcareDirectoryController::class, 'index']);
    Route::get('/healthcare-network/healthcare-directory/{id}', [HealthcareDirectoryController::class, 'show']);
});
