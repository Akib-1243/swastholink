<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\ExternalSystems\Services;

use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;
use App\Modules\Interoperability\DataExchange\Models\ExternalPatientMapping;
use App\Modules\Interoperability\DataExchange\Models\SourceRecord;
use App\Modules\Interoperability\ExternalSystems\Enums\IntegrationStatus;
use App\Modules\Interoperability\ExternalSystems\Models\ExternalSystem;
use App\Modules\Interoperability\ExternalSystems\Policies\IntegrationPolicy;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Privacy\ConsentManagement\Services\ConsentEvaluationService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class IntegrationService
{
    public function __construct(private IntegrationPolicy $policy, private ConsentEvaluationService $consents) {}

    /**
     * @return Builder<ExternalSystem>
     */
    public function managedBy(User $user): Builder
    {
        return ExternalSystem::query()->with('patientMappings')->whereIn('workspace_id', $this->policy->workspaceIds($user));
    }

    /**
     * A wrong mapping would put one person's results in another person's history, so a key that
     * already brought records stays with its patient. Call inside a transaction.
     *
     * @param  list<array{externalPatientKey: string, patientId: string|null}>  $mappings
     */
    public function mapPatients(ExternalSystem $system, array $mappings): void
    {
        abort_if($system->status === IntegrationStatus::Disabled, 409, 'This system is disabled.');
        foreach ($mappings as $index => ['externalPatientKey' => $key, 'patientId' => $patientId]) {
            $mapping = $system->patientMappings()->where('external_patient_key', $key)->first();
            if ($patientId === null) {
                $mapping?->update(['status' => ExternalPatientMapping::REVOKED]);

                continue;
            }

            $patientId = Str::lower($patientId);
            // The same answer for an unknown patient, so an id cannot be tested here.
            if (! $this->consents->workspaceMayWrite($patientId, $system->workspace_id, ClinicalRecordKind::DiagnosticReport)) {
                $this->refuse($index, 'This patient has not allowed the workspace to add test reports.');
            }
            if ($mapping !== null && $mapping->patient_id !== $patientId && $this->hasImported($system, $mapping->patient_id)) {
                $this->refuse($index, 'This key already brought records for another patient.');
            }
            $system->patientMappings()->updateOrCreate(['external_patient_key' => $key], ['patient_id' => $patientId, 'status' => ExternalPatientMapping::VERIFIED]);
        }
    }

    private function hasImported(ExternalSystem $system, string $patientId): bool
    {
        return SourceRecord::query()->where('external_system_id', $system->id)
            ->whereHas('record', fn ($q) => $q->where('patient_id', $patientId))->exists();
    }

    private function refuse(int $index, string $message): never
    {
        throw ValidationException::withMessages(["patientMappings.{$index}.patientId" => [$message]]);
    }
}
