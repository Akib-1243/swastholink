<?php

declare(strict_types=1);

use App\Modules\CareDelivery\Appointments\Controllers\AppointmentController;
use App\Modules\CareDelivery\Consultations\Controllers\ConsultationController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:web', 'account.active', 'throttle:api', 'transactional'])->whereUuid('id')->group(function (): void {
    Route::get('/schedules', [AppointmentController::class, 'schedules']);
    Route::get('/schedules/{id}', [AppointmentController::class, 'schedules']);
    Route::post('/schedules', [AppointmentController::class, 'schedule']);
    Route::patch('/schedules/{id}', [AppointmentController::class, 'updateSchedule']);
    Route::get('/appointments', [AppointmentController::class, 'index']);
    Route::get('/appointments/{id}', [AppointmentController::class, 'index']);
    Route::post('/appointments', [AppointmentController::class, 'store']);
    Route::post('/appointments/{id}/confirm', [AppointmentController::class, 'transition'])->defaults('action', 'confirm');
    Route::post('/appointments/{id}/reschedule', [AppointmentController::class, 'transition'])->defaults('action', 'reschedule');
    Route::post('/appointments/{id}/cancel', [AppointmentController::class, 'transition'])->defaults('action', 'cancel');
});

Route::middleware(['auth:web', 'account.active', 'throttle:api'])->whereUuid('id')->group(function (): void {
    Route::get('/consultations', [ConsultationController::class, 'index']);
    Route::get('/consultations/{id}', [ConsultationController::class, 'show']);
});
