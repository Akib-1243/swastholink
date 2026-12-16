<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareEpisodes\Services;

use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;
use App\Modules\HealthcareNetwork\Professionals\Models\Professional;
use App\Modules\HealthcareNetwork\Professionals\Services\ProviderAccess;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Privacy\ConsentManagement\Services\ConsentEvaluationService;
use Illuminate\Validation\ValidationException;

/** Who may write care for a patient, and who may be named to give it. */
final class CareAccess
{
    public function __construct(private ConsentEvaluationService $consents, private ProviderAccess $providers) {}

    public function authorizeWrite(User $user, string $patientId, string $workspaceId): void
    {
        abort_unless($this->consents->mayWrite($user, $patientId, $workspaceId, ClinicalRecordKind::CarePlan), 403,
            'The patient has not agreed that you manage their care for this workspace.');
    }

    /** A verified professional who works in the workspace. The field is named in the error. */
    public function teamMember(string $professionalId, string $workspaceId, string $field): Professional
    {
        $professional = Professional::query()->with('user')->find($professionalId);
        $user = $professional?->user;
        if ($professional === null || $user === null || $this->providers->professional($user) === null
            || ! in_array($workspaceId, $this->providers->workspaceIds($user), true)) {
            throw ValidationException::withMessages([$field => ['This person is not a verified professional of the workspace.']]);
        }

        return $professional;
    }
}
