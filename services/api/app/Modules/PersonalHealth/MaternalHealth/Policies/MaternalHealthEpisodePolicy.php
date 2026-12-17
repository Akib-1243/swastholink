<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\MaternalHealth\Policies;

use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Privacy\ConsentManagement\Services\ConsentEvaluationService;

/** There is no separate consent for pregnancy data: the patient's consent for conditions opens it. */
final class MaternalHealthEpisodePolicy
{
    public function __construct(private ConsentEvaluationService $consents) {}

    public function write(User $actor, string $patientId, string $workspaceId): bool
    {
        return $this->consents->mayWrite($actor, $patientId, $workspaceId, ClinicalRecordKind::Condition);
    }

    /** Adding one tells whether a pregnancy is already followed elsewhere, so reading must be allowed too. */
    public function create(User $actor, string $patientId, string $workspaceId): bool
    {
        return $this->write($actor, $patientId, $workspaceId) && $this->consents->mayRead($actor, $patientId, $workspaceId, ClinicalRecordKind::Condition);
    }
}
