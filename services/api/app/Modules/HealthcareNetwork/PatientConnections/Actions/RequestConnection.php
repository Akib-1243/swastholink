<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\PatientConnections\Actions;

use App\Modules\HealthcareNetwork\HealthcareOrganizations\Queries\ProviderWorkspaceQuery;
use App\Modules\HealthcareNetwork\PatientConnections\Enums\ConnectionStatus;
use App\Modules\HealthcareNetwork\PatientConnections\Models\Connection;
use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\HealthcareNetwork\Professionals\Queries\VerifiedProfessionalQuery;
use App\Modules\HealthcareNetwork\Professionals\Services\ProviderAccess;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Validation\ValidationException;

/** A patient asks an approved provider, or a provider asks a patient. Call inside a transaction. */
final class RequestConnection
{
    public function __construct(
        private ProviderAccess $access,
        private VerifiedProfessionalQuery $professionals,
        private ProviderWorkspaceQuery $workspaces,
    ) {}

    public function handle(User $actor, string $patientId, ?string $professionalId, ?string $workspaceId): Connection
    {
        // Locking the patient makes a repeated request see the first one.
        $patient = Patient::query()->whereKey($patientId)->where('status', 'active')->whereNotNull('user_id')->lockForUpdate()->first();

        if ($patient?->user_id === $actor->id) {
            $this->ensureApproved($actor, $professionalId, $workspaceId);
        } else {
            abort_unless($this->actsFor($actor, $professionalId, $workspaceId), 403);
            abort_if($patient === null, 404);
        }

        $open = Connection::query()->where('patient_id', $patientId)->where('professional_id', $professionalId)->where('workspace_id', $workspaceId)
            ->whereIn('status', [ConnectionStatus::Requested, ConnectionStatus::Accepted])->exists();
        abort_if($open, 409, 'A connection or request already exists for this provider.');

        return Connection::query()->create([
            'patient_id' => $patientId,
            'professional_id' => $professionalId,
            'workspace_id' => $workspaceId,
            'requested_by' => $actor->id,
        ]);
    }

    private function ensureApproved(User $patient, ?string $professionalId, ?string $workspaceId): void
    {
        $approved = $professionalId !== null
            ? $this->professionals->published()->whereKey($professionalId)->where('user_id', '!=', $patient->id)->exists()
            : $this->workspaces->reviewed()->whereKey($workspaceId)->exists();
        if (! $approved) {
            throw ValidationException::withMessages([$professionalId !== null ? 'professionalId' : 'workspaceId' => ['This provider is not available.']]);
        }
    }

    private function actsFor(User $actor, ?string $professionalId, ?string $workspaceId): bool
    {
        return $professionalId !== null
            ? $this->access->professional($actor)?->id === $professionalId
            : in_array($workspaceId, $this->access->workspaceIds($actor), true);
    }
}
