<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\Prescriptions\Controllers;

use App\Modules\Clinical\PatientRecords\Controllers\ClinicalEntryController;
use App\Modules\Clinical\PatientRecords\Models\ClinicalEntry;
use App\Modules\Clinical\PatientRecords\Services\ClinicalEntryService;
use App\Modules\Clinical\PatientRecords\Services\ClinicalRecordAccessLog;
use App\Modules\MedicationManagement\Prescriptions\Models\Prescription;
use App\Modules\MedicationManagement\Prescriptions\Requests\StorePrescriptionRequest;
use App\Modules\MedicationManagement\Prescriptions\Resources\PrescriptionResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\SharedServices\Notifications\Services\OutboxService;
use Illuminate\Http\JsonResponse;

final class PrescriptionController extends ClinicalEntryController
{
    public function __construct(
        ClinicalEntryService $entries,
        ClinicalRecordAccessLog $log,
        AuditService $audit,
        private OutboxService $outbox,
    ) {
        parent::__construct($entries, $log, $audit);
    }

    public function store(StorePrescriptionRequest $request): JsonResponse
    {
        $response = $this->create($request);

        // A new prescription is the signed order a pharmacy may dispense against.
        $prescription = $response->getData(true);
        $prescriptionId = (string) $prescription['id'];
        $workspaceId = $prescription['record']['workspace']['id'] ?? null;
        $this->outbox->record('prescription.signed', 'prescription', $prescriptionId, ['prescriptionId' => $prescriptionId], workspaceId: is_string($workspaceId) ? $workspaceId : null);

        return $response;
    }

    public function amend(StorePrescriptionRequest $request, string $id): JsonResponse
    {
        return $this->correct($request, $id);
    }

    protected function entry(): ClinicalEntry
    {
        return new Prescription;
    }

    protected function resource(): string
    {
        return PrescriptionResource::class;
    }
}
