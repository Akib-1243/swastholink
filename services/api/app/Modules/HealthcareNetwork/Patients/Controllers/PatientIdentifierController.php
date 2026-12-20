<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Patients\Controllers;

use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\HealthcareNetwork\Patients\Models\PatientIdentifier;
use App\Modules\HealthcareNetwork\Patients\Policies\PatientIdentifierPolicy;
use App\Modules\HealthcareNetwork\Patients\Requests\StorePatientIdentifierRequest;
use App\Modules\HealthcareNetwork\Patients\Resources\PatientIdentifierResource;
use App\Modules\HealthcareNetwork\Patients\Services\PatientIdentifierService;
use App\Modules\Platform\Audit\Services\AuditService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * HTTP surface for a patient's government and local identifiers.
 *
 * Every list/show response is masked to the last four digits. The full value is
 * returned only by `reveal`, to the patient, and every read or change writes an
 * audit event. A patient the caller cannot see is a 404, never a 403.
 */
final class PatientIdentifierController
{
    public function __construct(
        private PatientIdentifierService $identifiers,
        private PatientIdentifierPolicy $policy,
        private AuditService $audit,
    ) {}

    public function index(Request $request, string $id): JsonResponse
    {
        $patient = $this->visiblePatient($request, $id);

        $rows = PatientIdentifier::query()
            ->where('patient_id', $patient->id)
            ->orderByDesc('created_at')
            ->get()
            ->map(fn (PatientIdentifier $identifier): array => (new PatientIdentifierResource($identifier))->resolve($request))
            ->all();

        return response()->json(['data' => $rows]);
    }

    public function store(StorePatientIdentifierRequest $request, string $id): JsonResponse
    {
        $patient = $this->visiblePatient($request, $id);
        abort_unless($this->policy->create($request->user(), $patient), 403, 'Only the patient can record an identifier.');

        $identifier = $this->identifiers->add(
            $patient,
            $request->user(),
            (string) $request->validated('type'),
            (string) $request->validated('value'),
            (string) ($request->validated('issuingCountry') ?? 'BD'),
        );

        $this->audit->record($request, 'patient.identifier.create', 'patient', $patient->id);

        return response()->json((new PatientIdentifierResource($identifier))->resolve($request), 201);
    }

    public function reveal(Request $request, string $id, string $identifierId): JsonResponse
    {
        $identifier = $this->find($request, $id, $identifierId);
        abort_unless($this->policy->reveal($request->user(), $identifier), 403, 'Only the patient can view the full identifier.');

        $this->audit->record($request, 'patient.identifier.read', 'patient', $identifier->patient_id);

        return response()->json(['value' => $this->identifiers->reveal($identifier)]);
    }

    public function verify(Request $request, string $id, string $identifierId): JsonResponse
    {
        $identifier = $this->find($request, $id, $identifierId);
        abort_unless($this->policy->verify($request->user(), $identifier), 403, 'Only a verifier can verify an identifier.');

        $data = $request->validate([
            'method' => ['sometimes', 'string', 'in:'.implode(',', PatientIdentifier::METHODS)],
        ]);

        $verified = $this->identifiers->verify($identifier, $request->user(), $data['method'] ?? PatientIdentifier::METHOD_DOCUMENT_SEEN);

        $this->audit->record($request, 'patient.identifier.verify', 'patient', $identifier->patient_id);

        return response()->json((new PatientIdentifierResource($verified))->resolve($request));
    }

    public function retire(Request $request, string $id, string $identifierId): JsonResponse
    {
        $identifier = $this->find($request, $id, $identifierId);
        abort_unless($this->policy->retire($request->user(), $identifier), 403, 'Only the patient can retire an identifier.');

        $retired = $this->identifiers->retire($identifier);

        $this->audit->record($request, 'patient.identifier.retire', 'patient', $identifier->patient_id);

        return response()->json((new PatientIdentifierResource($retired))->resolve($request));
    }

    private function visiblePatient(Request $request, string $id): Patient
    {
        $patient = Patient::query()->where('status', 'active')->findOrFail($id);
        abort_unless($this->policy->viewAny($request->user(), $patient), 404);

        return $patient;
    }

    private function find(Request $request, string $id, string $identifierId): PatientIdentifier
    {
        $patient = $this->visiblePatient($request, $id);

        return PatientIdentifier::query()
            ->where('patient_id', $patient->id)
            ->findOrFail($identifierId);
    }
}
