<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\Prescriptions\Controllers;

use App\Modules\Clinical\PatientRecords\Services\ClinicalRecordAccessLog;
use App\Modules\MedicationManagement\Prescriptions\Resources\PrescriptionVerificationResource;
use App\Modules\MedicationManagement\Prescriptions\Services\PrescriptionAccess;
use App\Modules\Platform\Audit\Services\AuditService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Read-only pharmacy check (gap G-17).
 *
 * A workspace whose professional holds the patient's read consent for prescriptions may check whether a
 * prescription is still valid and see its lines — without the free-text instructions or the full record.
 */
final class PrescriptionVerifyController
{
    public function __construct(
        private PrescriptionAccess $prescriptions,
        private ClinicalRecordAccessLog $log,
        private AuditService $audit,
    ) {}

    public function verify(Request $request, string $id): JsonResponse
    {
        $prescription = $this->prescriptions->prescription($request->user(), $id);
        $prescription->load(['record.patient', 'record.workspace']);

        $this->log->opened($request, array_filter([$prescription->record]));
        $this->audit->record($request, 'prescription.verify', 'clinical_record', $prescription->record_id,
            workspaceId: $prescription->record?->workspace_id);

        return response()->json((new PrescriptionVerificationResource($prescription))->resolve($request));
    }
}
