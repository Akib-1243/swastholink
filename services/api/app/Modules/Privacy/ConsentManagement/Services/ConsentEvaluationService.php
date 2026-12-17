<?php

declare(strict_types=1);

namespace App\Modules\Privacy\ConsentManagement\Services;

use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;
use App\Modules\Clinical\PatientRecords\Models\PatientRecord;
use App\Modules\HealthcareNetwork\HealthcareOrganizations\Queries\ProviderWorkspaceQuery;
use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\HealthcareNetwork\Professionals\Services\ProviderAccess;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Privacy\ConsentManagement\Enums\ConsentAction;
use App\Modules\Privacy\ConsentManagement\Models\Consent;
use Illuminate\Database\Eloquent\Builder;

/**
 * The only place that decides who may open or write a patient's records.
 *
 * Every clinical module asks here. The answer is read from the database each time, so a revoked
 * or expired consent, a lost licence or a suspended workspace stops access on the next request.
 */
final class ConsentEvaluationService
{
    public function __construct(private ProviderAccess $providers, private ProviderWorkspaceQuery $workspaces) {}

    /**
     * Consents that work for this user right now.
     *
     * @return Builder<Consent>
     */
    public function activeFor(User $user): Builder
    {
        $workspaceIds = $this->providers->workspaceIds($user);
        $licensed = $this->providers->professional($user) !== null;

        return Consent::query()->unexpired()->where('valid_from', '<=', now())
            ->whereHas('patient', fn ($q) => $q->where('status', 'active'))
            ->where(fn ($q) => $q->whereIn('recipient_workspace_id', $workspaceIds)
                ->when($licensed, fn ($direct) => $direct->orWhere('recipient_user_id', $user->id)));
    }

    /**
     * The user's own records, and those a patient lets them read.
     *
     * @return Builder<PatientRecord>
     */
    public function readable(User $user, ?string $workspaceId = null): Builder
    {
        $consents = $this->allowingRecord($this->activeFor($user));
        if ($workspaceId !== null) {
            return PatientRecord::query()->where('patient_records.workspace_id', $workspaceId)->whereExists($consents->where('recipient_workspace_id', $workspaceId));
        }

        return PatientRecord::query()->where(fn ($q) => $q
            ->whereIn('patient_records.patient_id', Patient::query()->where('user_id', $user->id)->select('id'))
            ->orWhereExists($consents));
    }

    /**
     * For care data that is not a medical record. Matches the rows of an outer query whose workspace the user works in
     * and whose patient lets that workspace, or this user, read every record of the kind.
     *
     * @return Builder<Consent>
     */
    public function sharing(User $user, ClinicalRecordKind $kind, string $patientColumn, string $workspaceColumn): Builder
    {
        return $this->activeFor($user)->whereColumn('consent_grants.patient_id', $patientColumn)
            ->whereIn($workspaceColumn, $this->providers->workspaceIds($user))
            ->where(fn ($q) => $q->whereColumn('consent_grants.recipient_workspace_id', $workspaceColumn)->orWhere('consent_grants.recipient_user_id', $user->id))
            ->whereHas('scopes', fn ($scope) => $scope->where('action', ConsentAction::Read)->where('record_kind', $kind));
    }

    /** Whether the user may add a record of this kind for the workspace, or correct the given one. */
    public function mayWrite(User $user, string $patientId, string $workspaceId, ClinicalRecordKind $kind, ?string $recordId = null): bool
    {
        return $this->allows(ConsentAction::Write, $user, $patientId, $workspaceId, $kind, $recordId);
    }

    /** Whether the user may read records of this kind, or the given one, in the name of the workspace. */
    public function mayRead(User $user, string $patientId, string $workspaceId, ClinicalRecordKind $kind, ?string $recordId = null): bool
    {
        return $this->allows(ConsentAction::Read, $user, $patientId, $workspaceId, $kind, $recordId);
    }

    private function allows(ConsentAction $action, User $user, string $patientId, string $workspaceId, ClinicalRecordKind $kind, ?string $recordId): bool
    {
        // A consent given to one workspace cannot be used to write in the name of another.
        return in_array($workspaceId, $this->providers->workspaceIds($user), true)
            && $this->activeFor($user)->where('patient_id', $patientId)
                ->where(fn ($q) => $q->where('recipient_workspace_id', $workspaceId)->orWhere('recipient_user_id', $user->id))
                ->whereHas('scopes', fn ($scope) => $scope->where('action', $action)->where(fn ($q) => $q
                    ->where('record_kind', $kind)
                    ->when($recordId !== null, fn ($one) => $one->orWhere('record_id', $recordId))))
                ->exists();
    }

    /**
     * Whether a workspace may receive records of this kind from a connected system.
     * Only a consent given to the workspace itself counts, because no person is acting.
     */
    public function workspaceMayWrite(string $patientId, string $workspaceId, ClinicalRecordKind $kind): bool
    {
        return $this->workspaceMay(ConsentAction::Write, $patientId, $workspaceId, $kind);
    }

    /** Whether the patient shares every record of this kind with the workspace itself, which must be a reviewed provider. */
    public function workspaceMay(ConsentAction $action, string $patientId, string $workspaceId, ClinicalRecordKind $kind): bool
    {
        return Consent::query()->unexpired()->where('valid_from', '<=', now())
            ->where('patient_id', $patientId)->where('recipient_workspace_id', $workspaceId)
            ->whereHas('patient', fn ($q) => $q->where('status', 'active'))
            ->whereIn('recipient_workspace_id', $this->workspaces->reviewed()->select('id'))
            ->whereHas('scopes', fn ($scope) => $scope->where('action', $action)->where('record_kind', $kind))
            ->exists();
    }

    /** Whether the user may read every record of this kind, and not only some of them. */
    public function readsWhole(User $user, Patient $patient, ClinicalRecordKind $kind): bool
    {
        return $patient->user_id === $user->id
            || $this->activeFor($user)->where('patient_id', $patient->id)
                ->whereHas('scopes', fn ($scope) => $scope->where('action', ConsentAction::Read)->where('record_kind', $kind))->exists();
    }

    /**
     * The records this one consent lets its recipient read.
     *
     * @return Builder<PatientRecord>
     */
    public function coveredBy(Consent $consent): Builder
    {
        return PatientRecord::query()->where('patient_records.patient_id', $consent->patient_id)
            ->whereExists($this->allowingRecord(Consent::query()->whereKey($consent->id)));
    }

    /**
     * Keeps the consents that allow reading the record of the outer query.
     *
     * @param  Builder<Consent>  $consents
     * @return Builder<Consent>
     */
    private function allowingRecord(Builder $consents): Builder
    {
        return $consents->whereColumn('consent_grants.patient_id', 'patient_records.patient_id')
            ->whereHas('scopes', fn ($scope) => $scope->where('action', ConsentAction::Read)->where(fn ($q) => $q
                ->whereColumn('consent_scopes.record_kind', 'patient_records.record_kind')
                ->orWhereColumn('consent_scopes.record_id', 'patient_records.id')));
    }
}
