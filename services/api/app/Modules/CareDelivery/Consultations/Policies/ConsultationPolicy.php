<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Consultations\Policies;

use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;
use App\Modules\Clinical\PatientRecords\Models\PatientRecord;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Privacy\ConsentManagement\Services\ConsentEvaluationService;

final class ConsultationPolicy
{
    public function __construct(private ConsentEvaluationService $consents) {}

    /** The workspace that wrote the encounter, while the patient still allows this. */
    public function write(User $user, PatientRecord $encounter): bool
    {
        return $this->consents->mayWrite($user, $encounter->patient_id, $encounter->workspace_id, ClinicalRecordKind::Encounter, $encounter->id);
    }
}
