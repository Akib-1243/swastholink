<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\MedicationDispensing\Policies;

use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Privacy\ConsentManagement\Services\ConsentEvaluationService;

final class MedicationDispensePolicy
{
    public function __construct(private ConsentEvaluationService $consents) {}

    /** A verified professional of the workspace that hands out the medicine, whom the patient lets read the prescription. */
    public function dispense(User $user, string $patientId, string $workspaceId, ?string $recordId): bool
    {
        return $this->consents->mayRead($user, $patientId, $workspaceId, ClinicalRecordKind::Prescription, $recordId);
    }
}
