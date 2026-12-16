<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\MedicationReconciliation\Controllers;

use App\Modules\CareDelivery\CareEpisodes\Requests\ChangeCareStatusRequest;
use App\Modules\Clinical\PatientRecords\Controllers\ClinicalEntryController;
use App\Modules\Clinical\PatientRecords\Models\ClinicalEntry;
use App\Modules\MedicationManagement\MedicationReconciliation\Actions\CompleteMedicationReconciliation;
use App\Modules\MedicationManagement\MedicationReconciliation\Models\MedicationReconciliation;
use App\Modules\MedicationManagement\MedicationReconciliation\Requests\StoreMedicationReconciliationRequest;
use App\Modules\MedicationManagement\MedicationReconciliation\Resources\MedicationReconciliationResource;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Http\JsonResponse;

final class MedicationReconciliationController extends ClinicalEntryController
{
    public function store(StoreMedicationReconciliationRequest $request): JsonResponse
    {
        return $this->create($request);
    }

    public function amend(StoreMedicationReconciliationRequest $request, string $id): JsonResponse
    {
        return $this->correct($request, $id);
    }

    public function complete(ChangeCareStatusRequest $request, string $id, CompleteMedicationReconciliation $complete): JsonResponse
    {
        $review = $this->find($request, $id);
        /** @var User $user */
        $user = $request->user();
        $complete->handle($request, $user, $review);
        $this->audit->record($request, 'clinical.medication_reconciliation.complete', 'clinical_record', $review->record_id, workspaceId: $review->record?->workspace_id);

        return $this->respond($request, $review);
    }

    protected function entry(): ClinicalEntry
    {
        return new MedicationReconciliation;
    }

    protected function resource(): string
    {
        return MedicationReconciliationResource::class;
    }
}
