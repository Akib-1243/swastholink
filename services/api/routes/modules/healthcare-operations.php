<?php

declare(strict_types=1);

use App\Modules\HealthcareOperations\AdmissionManagement\Controllers\AdmissionRequestController;
use App\Modules\HealthcareOperations\BedManagement\Controllers\BedController;
use App\Modules\HealthcareOperations\BloodServices\Controllers\BloodServiceController;
use App\Modules\HealthcareOperations\CriticalCare\Controllers\CriticalCareStayController;
use App\Modules\HealthcareOperations\DischargeManagement\Controllers\DischargeSummaryController;
use App\Modules\HealthcareOperations\EmergencyManagement\Controllers\EmergencyVisitController;
use App\Modules\HealthcareOperations\EquipmentManagement\Controllers\EquipmentAssetController;
use App\Modules\HealthcareOperations\FacilityManagement\Controllers\FacilityMaintenanceController;
use App\Modules\HealthcareOperations\InpatientManagement\Controllers\InpatientStayController;
use App\Modules\HealthcareOperations\InstitutionalManagement\Controllers\InstitutionalProfileController;
use App\Modules\HealthcareOperations\NursingManagement\Controllers\NursingNoteController;
use App\Modules\HealthcareOperations\OperatingRoomManagement\Controllers\OperatingRoomController;
use App\Modules\HealthcareOperations\OutpatientManagement\Controllers\OutpatientVisitController;
use App\Modules\HealthcareOperations\QueueManagement\Controllers\QueueTicketController;
use App\Modules\HealthcareOperations\TransferManagement\Controllers\PatientTransferController;
use App\Modules\HealthcareOperations\WardManagement\Controllers\WardController;
use App\Modules\HealthcareOperations\WorkforceManagement\Controllers\WorkforceShiftController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:web', 'account.active', 'throttle:api', 'transactional'])->prefix('healthcare-operations')->whereUuid('id')->group(function (): void {
    // The visits patients make to an outpatient department.
    Route::get('/outpatient-management', [OutpatientVisitController::class, 'index']);
    Route::get('/outpatient-management/{id}', [OutpatientVisitController::class, 'show']);
    Route::post('/outpatient-management', [OutpatientVisitController::class, 'store']);
    Route::post('/outpatient-management/{id}/start', [OutpatientVisitController::class, 'start']);
    Route::post('/outpatient-management/{id}/complete', [OutpatientVisitController::class, 'complete']);
    Route::post('/outpatient-management/{id}/cancel', [OutpatientVisitController::class, 'cancel']);

    // The stays patients have in a hospital.
    Route::get('/inpatient-management', [InpatientStayController::class, 'index']);
    Route::get('/inpatient-management/{id}', [InpatientStayController::class, 'show']);
    Route::post('/inpatient-management', [InpatientStayController::class, 'store']);
    Route::post('/inpatient-management/{id}/discharge', [InpatientStayController::class, 'discharge']);
    Route::post('/inpatient-management/{id}/cancel', [InpatientStayController::class, 'cancel']);

    // The requests to admit a patient to a hospital.
    Route::get('/admission-management', [AdmissionRequestController::class, 'index']);
    Route::get('/admission-management/{id}', [AdmissionRequestController::class, 'show']);
    Route::post('/admission-management', [AdmissionRequestController::class, 'store']);
    Route::post('/admission-management/{id}/approve', [AdmissionRequestController::class, 'approve']);
    Route::post('/admission-management/{id}/decline', [AdmissionRequestController::class, 'decline']);
    Route::post('/admission-management/{id}/admit', [AdmissionRequestController::class, 'admit']);
    Route::post('/admission-management/{id}/cancel', [AdmissionRequestController::class, 'cancel']);

    // The summaries written before a patient leaves the hospital.
    Route::get('/discharge-management', [DischargeSummaryController::class, 'index']);
    Route::get('/discharge-management/{id}', [DischargeSummaryController::class, 'show']);
    Route::post('/discharge-management', [DischargeSummaryController::class, 'store']);
    Route::patch('/discharge-management/{id}', [DischargeSummaryController::class, 'update']);
    Route::post('/discharge-management/{id}/approve', [DischargeSummaryController::class, 'approve']);

    // The moves of a patient from one ward to another.
    Route::get('/transfer-management', [PatientTransferController::class, 'index']);
    Route::get('/transfer-management/{id}', [PatientTransferController::class, 'show']);
    Route::post('/transfer-management', [PatientTransferController::class, 'store']);
    Route::post('/transfer-management/{id}/accept', [PatientTransferController::class, 'accept']);
    Route::post('/transfer-management/{id}/decline', [PatientTransferController::class, 'decline']);
    Route::post('/transfer-management/{id}/complete', [PatientTransferController::class, 'complete']);
    Route::post('/transfer-management/{id}/cancel', [PatientTransferController::class, 'cancel']);

    // The queues patients wait in.
    Route::get('/queue-management', [QueueTicketController::class, 'index']);
    Route::get('/queue-management/{id}', [QueueTicketController::class, 'show']);
    Route::post('/queue-management', [QueueTicketController::class, 'store']);
    Route::post('/queue-management/{id}/call', [QueueTicketController::class, 'call']);
    Route::post('/queue-management/{id}/start', [QueueTicketController::class, 'start']);
    Route::post('/queue-management/{id}/complete', [QueueTicketController::class, 'complete']);
    Route::post('/queue-management/{id}/skip', [QueueTicketController::class, 'skip']);
    Route::post('/queue-management/{id}/cancel', [QueueTicketController::class, 'cancel']);

    // The beds patients lie in.
    Route::get('/bed-management', [BedController::class, 'index']);
    Route::get('/bed-management/{id}', [BedController::class, 'show']);
    Route::post('/bed-management', [BedController::class, 'store']);
    Route::patch('/bed-management/{id}', [BedController::class, 'update']);
    Route::post('/bed-management/{id}/assign', [BedController::class, 'assign']);
    Route::post('/bed-management/{id}/release', [BedController::class, 'release']);

    // The wards patients may be admitted to.
    Route::get('/ward-management', [WardController::class, 'index']);
    Route::get('/ward-management/{id}', [WardController::class, 'show']);
    Route::post('/ward-management', [WardController::class, 'store']);
    Route::patch('/ward-management/{id}', [WardController::class, 'update']);

    // The nurses' notes about a patient during a shift.
    Route::get('/nursing-management', [NursingNoteController::class, 'index']);
    Route::get('/nursing-management/{id}', [NursingNoteController::class, 'show']);
    Route::post('/nursing-management', [NursingNoteController::class, 'store']);
    Route::post('/nursing-management/{id}/amendments', [NursingNoteController::class, 'amend']);

    // The arrivals at the emergency department.
    Route::get('/emergency-management', [EmergencyVisitController::class, 'index']);
    Route::get('/emergency-management/{id}', [EmergencyVisitController::class, 'show']);
    Route::post('/emergency-management', [EmergencyVisitController::class, 'store']);
    Route::post('/emergency-management/{id}/start', [EmergencyVisitController::class, 'start']);
    Route::post('/emergency-management/{id}/complete', [EmergencyVisitController::class, 'complete']);

    // The time patients spend in critical care.
    Route::get('/critical-care', [CriticalCareStayController::class, 'index']);
    Route::get('/critical-care/{id}', [CriticalCareStayController::class, 'show']);
    Route::post('/critical-care', [CriticalCareStayController::class, 'store']);
    Route::post('/critical-care/{id}/end', [CriticalCareStayController::class, 'end']);

    // The rooms operations are performed in, and the bookings made for them.
    Route::get('/operating-room-management', [OperatingRoomController::class, 'index']);
    Route::get('/operating-room-management/{id}', [OperatingRoomController::class, 'show']);
    Route::post('/operating-room-management', [OperatingRoomController::class, 'storeOperationBooking']);
    Route::post('/operating-room-management/rooms', [OperatingRoomController::class, 'store']);
    Route::patch('/operating-room-management/rooms/{roomId}', [OperatingRoomController::class, 'update'])->whereUuid('roomId');
    Route::post('/operating-room-management/{id}/confirm', [OperatingRoomController::class, 'confirm']);
    Route::post('/operating-room-management/{id}/start', [OperatingRoomController::class, 'start']);
    Route::post('/operating-room-management/{id}/complete', [OperatingRoomController::class, 'complete']);
    Route::post('/operating-room-management/{id}/cancel', [OperatingRoomController::class, 'cancel']);

    // The units of blood, the requests for them, and the tests that join them.
    Route::get('/blood-services', [BloodServiceController::class, 'index']);
    Route::get('/blood-services/{id}', [BloodServiceController::class, 'show']);
    Route::post('/blood-services', [BloodServiceController::class, 'storeBloodRequest']);
    Route::post('/blood-services/units', [BloodServiceController::class, 'store']);
    Route::post('/blood-services/units/{unitId}/release', [BloodServiceController::class, 'release'])->whereUuid('unitId');
    Route::post('/blood-services/units/{unitId}/discard', [BloodServiceController::class, 'discard'])->whereUuid('unitId');
    Route::post('/blood-services/crossmatches/{crossmatchId}/transfuse', [BloodServiceController::class, 'transfuse'])->whereUuid('crossmatchId');
    Route::post('/blood-services/crossmatches/{crossmatchId}/return', [BloodServiceController::class, 'return'])->whereUuid('crossmatchId');
    Route::post('/blood-services/{id}/match', [BloodServiceController::class, 'match']);
    Route::post('/blood-services/{id}/issue', [BloodServiceController::class, 'issue']);
    Route::post('/blood-services/{id}/complete', [BloodServiceController::class, 'complete']);
    Route::post('/blood-services/{id}/cancel', [BloodServiceController::class, 'cancel']);
});

// EquipmentManagement: equipment management.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('healthcare-operations/equipment-management')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [EquipmentAssetController::class, 'index']);
        Route::get('/{id}', [EquipmentAssetController::class, 'show']);
        Route::post('/', [EquipmentAssetController::class, 'store'])->middleware('transactional');
        Route::patch('/{id}', [EquipmentAssetController::class, 'update'])->middleware('transactional');
    });

// FacilityManagement: facility management.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('healthcare-operations/facility-management')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [FacilityMaintenanceController::class, 'index']);
        Route::get('/{id}', [FacilityMaintenanceController::class, 'show']);
        Route::post('/', [FacilityMaintenanceController::class, 'store'])->middleware('transactional');
        Route::patch('/{id}', [FacilityMaintenanceController::class, 'update'])->middleware('transactional');
    });

// InstitutionalManagement: institutional management.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('healthcare-operations/institutional-management')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [InstitutionalProfileController::class, 'index']);
        Route::get('/{id}', [InstitutionalProfileController::class, 'show']);
        Route::post('/', [InstitutionalProfileController::class, 'store'])->middleware('transactional');
        Route::patch('/{id}', [InstitutionalProfileController::class, 'update'])->middleware('transactional');
    });

// WorkforceManagement: workforce management.
Route::middleware(['auth:web', 'account.active', 'throttle:api'])
    ->prefix('healthcare-operations/workforce-management')
    ->whereUuid('id')
    ->group(function (): void {
        Route::get('/', [WorkforceShiftController::class, 'index']);
        Route::get('/{id}', [WorkforceShiftController::class, 'show']);
        Route::post('/', [WorkforceShiftController::class, 'store'])->middleware('transactional');
        Route::patch('/{id}', [WorkforceShiftController::class, 'update'])->middleware('transactional');
    });
