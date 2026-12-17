<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\PreventiveHealth\Policies;

use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;
use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Privacy\ConsentManagement\Services\ConsentEvaluationService;

final class PreventiveHealthPlanPolicy
{
    public function __construct(private ConsentEvaluationService $consents) {}

    /** A verified professional of the workspace whom the patient lets manage care. */
    public function write(User $actor, string $patientId, string $workspaceId): bool
    {
        return $this->consents->mayWrite($actor, $patientId, $workspaceId, ClinicalRecordKind::CarePlan);
    }

    /** Saying no is the right of the patient. */
    public function decline(User $actor, string $patientId, string $workspaceId): bool
    {
        return Patient::query()->whereKey($patientId)->where('user_id', $actor->id)->exists() || $this->write($actor, $patientId, $workspaceId);
    }
}
