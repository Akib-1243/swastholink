<?php

declare(strict_types=1);

use App\Modules\MedicalResponse\ActiveResponses\Controllers\ActiveResponseController;
use App\Modules\MedicalResponse\Coverage\Controllers\CoverageAreaController;
use App\Modules\MedicalResponse\Dispatch\Controllers\DispatchEventController;
use App\Modules\MedicalResponse\FleetManagement\Controllers\FleetVehicleController;
use App\Modules\MedicalResponse\MedicalHandovers\Controllers\MedicalHandoverController;
use App\Modules\MedicalResponse\MedicalTransfers\Controllers\MedicalTransferController;
use App\Modules\MedicalResponse\MedicalTransportation\Controllers\MedicalTransportTripController;
use App\Modules\MedicalResponse\PrehospitalCare\Controllers\PrehospitalRecordController;
use App\Modules\MedicalResponse\Readiness\Controllers\ReadinessCheckController;
use App\Modules\MedicalResponse\Responders\Controllers\ResponderController;
use App\Modules\MedicalResponse\ResponseAssignments\Controllers\ResponseAssignmentController;
use App\Modules\MedicalResponse\ResponseIncidents\Controllers\ResponseIncidentController;
use App\Modules\MedicalResponse\ResponseRequests\Controllers\ResponseRequestController;
use Illuminate\Support\Facades\Route;

// An active response is the progress of one unit answering one request.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('medical-response')
    ->whereUuid('id')
    ->group(function (): void {
        Route::post('/active-responses/{id}/dispatch', [ActiveResponseController::class, 'dispatch'])->middleware('transactional');
        Route::post('/active-responses/{id}/arrive', [ActiveResponseController::class, 'arrive'])->middleware('transactional');
        Route::post('/active-responses/{id}/transport', [ActiveResponseController::class, 'transport'])->middleware('transactional');
        Route::post('/active-responses/{id}/hand-over', [ActiveResponseController::class, 'handOver'])->middleware('transactional');
        Route::post('/active-responses/{id}/end', [ActiveResponseController::class, 'end'])->middleware('transactional');
        Route::post('/active-responses/{id}/cancel', [ActiveResponseController::class, 'cancel'])->middleware('transactional');
    });

// Coverage: coverage.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('medical-response/coverage')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [CoverageAreaController::class, 'index']);
        Route::get('/{id}', [CoverageAreaController::class, 'show']);
        Route::post('/', [CoverageAreaController::class, 'store'])->middleware('transactional');
        Route::patch('/{id}', [CoverageAreaController::class, 'update'])->middleware('transactional');
    });

// Dispatch: dispatch.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('medical-response/dispatch')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [DispatchEventController::class, 'index']);
        Route::get('/{id}', [DispatchEventController::class, 'show']);
        Route::post('/assignments', [DispatchEventController::class, 'assign'])->middleware('transactional');
    });

// FleetManagement: fleet management.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('medical-response/fleet-management')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [FleetVehicleController::class, 'index']);
        Route::get('/{id}', [FleetVehicleController::class, 'show']);
        Route::post('/', [FleetVehicleController::class, 'store'])->middleware('transactional');
        Route::patch('/{id}', [FleetVehicleController::class, 'update'])->middleware('transactional');
    });

// MedicalHandovers: medical handovers.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('medical-response/medical-handovers')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [MedicalHandoverController::class, 'index']);
        Route::get('/{id}', [MedicalHandoverController::class, 'show']);
        Route::post('/', [MedicalHandoverController::class, 'store'])->middleware('transactional');
        Route::post('/{id}/accept', [MedicalHandoverController::class, 'accept'])->middleware('transactional');
        Route::post('/{id}/refuse', [MedicalHandoverController::class, 'refuse'])->middleware('transactional');
    });

// MedicalTransfers: medical transfers.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('medical-response/medical-transfers')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [MedicalTransferController::class, 'index']);
        Route::get('/{id}', [MedicalTransferController::class, 'show']);
        Route::post('/', [MedicalTransferController::class, 'store'])->middleware('transactional');
        Route::post('/{id}/accept', [MedicalTransferController::class, 'accept'])->middleware('transactional');
        Route::post('/{id}/decline', [MedicalTransferController::class, 'decline'])->middleware('transactional');
        Route::post('/{id}/start', [MedicalTransferController::class, 'start'])->middleware('transactional');
        Route::post('/{id}/complete', [MedicalTransferController::class, 'complete'])->middleware('transactional');
        Route::post('/{id}/cancel', [MedicalTransferController::class, 'cancel'])->middleware('transactional');
    });

// MedicalTransportation: medical transportation.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('medical-response/medical-transportation')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [MedicalTransportTripController::class, 'index']);
        Route::get('/{id}', [MedicalTransportTripController::class, 'show']);
        Route::post('/', [MedicalTransportTripController::class, 'store'])->middleware('transactional');
        Route::post('/{id}/start', [MedicalTransportTripController::class, 'start'])->middleware('transactional');
        Route::post('/{id}/arrive', [MedicalTransportTripController::class, 'arrive'])->middleware('transactional');
        Route::post('/{id}/cancel', [MedicalTransportTripController::class, 'cancel'])->middleware('transactional');
    });

// PrehospitalCare: prehospital care.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('medical-response/prehospital-care')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [PrehospitalRecordController::class, 'index']);
        Route::get('/{id}', [PrehospitalRecordController::class, 'show']);
        Route::post('/', [PrehospitalRecordController::class, 'store'])->middleware('transactional');
        Route::post('/{id}/amendments', [PrehospitalRecordController::class, 'amend'])->middleware('transactional');
    });

// Readiness: readiness.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('medical-response/readiness')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [ReadinessCheckController::class, 'index']);
        Route::get('/{id}', [ReadinessCheckController::class, 'show']);
        Route::post('/', [ReadinessCheckController::class, 'store'])->middleware('transactional');
    });

// Responders: responders.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('medical-response/responders')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [ResponderController::class, 'index']);
        Route::get('/{id}', [ResponderController::class, 'show']);
        Route::post('/', [ResponderController::class, 'store'])->middleware('transactional');
        Route::patch('/{id}', [ResponderController::class, 'update'])->middleware('transactional');
    });

// ResponseAssignments: response assignments.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('medical-response/response-assignments')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [ResponseAssignmentController::class, 'index']);
        Route::get('/{id}', [ResponseAssignmentController::class, 'show']);
        Route::post('/', [ResponseAssignmentController::class, 'store'])->middleware('transactional');
        Route::post('/{id}/accept', [ResponseAssignmentController::class, 'accept'])->middleware('transactional');
        Route::post('/{id}/decline', [ResponseAssignmentController::class, 'decline'])->middleware('transactional');
        Route::post('/{id}/release', [ResponseAssignmentController::class, 'release'])->middleware('transactional');
    });

// ResponseIncidents: response incidents.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('medical-response/response-incidents')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [ResponseIncidentController::class, 'index']);
        Route::get('/{id}', [ResponseIncidentController::class, 'show']);
        Route::post('/', [ResponseIncidentController::class, 'store'])->middleware('transactional');
        Route::post('/{id}/resolve', [ResponseIncidentController::class, 'resolve'])->middleware('transactional');
    });

// ResponseRequests: response requests.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('medical-response/response-requests')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [ResponseRequestController::class, 'index']);
        Route::get('/{id}', [ResponseRequestController::class, 'show']);
        Route::post('/', [ResponseRequestController::class, 'store'])->middleware('transactional');
        Route::post('/{id}/cancel', [ResponseRequestController::class, 'cancel'])->middleware('transactional');
        Route::post('/{id}/accept', [ResponseRequestController::class, 'accept'])->middleware('transactional');
        Route::post('/{id}/decline', [ResponseRequestController::class, 'decline'])->middleware('transactional');
    });

// ActiveResponses: active responses.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('medical-response/active-responses')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [ActiveResponseController::class, 'index']);
        Route::get('/{id}', [ActiveResponseController::class, 'show']);
        Route::post('/', [ActiveResponseController::class, 'store'])->middleware('transactional');
    });
