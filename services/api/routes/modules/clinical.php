<?php

use App\Modules\Clinical\PatientRecords\Controllers\PatientRecordController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:web', 'account.active', 'throttle:api'])->whereUuid('id')->group(function (): void {
    Route::get('/patient-records', [PatientRecordController::class, 'index']);
    Route::get('/patient-records/{id}', [PatientRecordController::class, 'show']);
    Route::post('/patient-records', [PatientRecordController::class, 'store'])->middleware('transactional');
    Route::post('/patient-records/{id}/amendments', [PatientRecordController::class, 'amend'])->middleware('transactional');
});
