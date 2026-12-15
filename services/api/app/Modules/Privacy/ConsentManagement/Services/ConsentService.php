<?php

declare(strict_types=1);

namespace App\Modules\Privacy\ConsentManagement\Services;

use App\Modules\HealthcareNetwork\HealthcareOrganizations\Queries\ProviderWorkspaceQuery;
use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\HealthcareNetwork\Professionals\Models\Professional;
use App\Modules\HealthcareNetwork\Professionals\Queries\VerifiedProfessionalQuery;
use Illuminate\Validation\ValidationException;

/** Checks shared by asking for consent and giving it. */
final class ConsentService
{
    public function __construct(
        private VerifiedProfessionalQuery $professionals,
        private ProviderWorkspaceQuery $workspaces,
    ) {}

    /** Locking the patient makes a repeated request see the first one. */
    public function lockPatient(string $patientId): ?Patient
    {
        return Patient::query()->whereKey($patientId)->where('status', 'active')->lockForUpdate()->first();
    }

    /**
     * Only an approved provider can receive consent, and never the patient's own account.
     *
     * @return array{recipient_user_id: int|null, recipient_workspace_id: string|null}
     */
    public function recipient(Patient $patient, ?string $professionalId, ?string $workspaceId): array
    {
        if ($professionalId !== null) {
            $professional = $this->professionals->published()->whereKey($professionalId)->first();
            if ($professional instanceof Professional && $professional->user_id !== $patient->user_id) {
                return ['recipient_user_id' => $professional->user_id, 'recipient_workspace_id' => null];
            }
            throw ValidationException::withMessages(['recipientProfessionalId' => ['This provider is not available.']]);
        }
        if (! $this->workspaces->reviewed()->whereKey($workspaceId)->exists()) {
            throw ValidationException::withMessages(['recipientWorkspaceId' => ['This provider is not available.']]);
        }

        return ['recipient_user_id' => null, 'recipient_workspace_id' => $workspaceId];
    }
}
