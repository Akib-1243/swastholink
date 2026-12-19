<?php

declare(strict_types=1);

namespace App\Modules\Clinical\Encounters\Actions;

use App\Modules\Clinical\Encounters\Models\Encounter;
use App\Modules\Clinical\Encounters\Requests\StoreEncounterRequest;
use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;
use App\Modules\Clinical\PatientRecords\Services\ClinicalEntryService;
use App\Modules\HealthcareNetwork\Professionals\Services\ProviderAccess;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Privacy\ConsentManagement\Services\ConsentEvaluationService;
use Illuminate\Support\Facades\DB;

final class StartEncounter
{
    public function __construct(
        private ProviderAccess $providers,
        private ConsentEvaluationService $consents,
        private ClinicalEntryService $entries,
        private AuditService $audit,
    ) {}

    public function handle(StoreEncounterRequest $request): Encounter
    {
        return DB::transaction(function () use ($request): Encounter {
            $appointment = DB::table('appointments')
                ->where('id', $request->validated('appointmentId'))
                ->lockForUpdate()
                ->firstOrFail();
            $user = $request->actor();
            $professional = $this->providers->professional($user);

            abort_unless(
                $professional !== null
                    && $professional->getKey() === $appointment->professional_id
                    && in_array($appointment->workspace_id, $this->providers->workspaceIds($user), true),
                404,
            );
            abort_unless(
                $this->consents->mayWrite(
                    $user,
                    $appointment->patient_id,
                    $appointment->workspace_id,
                    ClinicalRecordKind::Encounter,
                ),
                403,
                'The patient has not allowed this.',
            );

            $encounter = Encounter::query()->with('record')
                ->where('appointment_id', $appointment->id)
                ->first();

            if ($encounter !== null) {
                abort_unless(
                    $encounter->record?->patient_id === $appointment->patient_id
                        && $encounter->record?->workspace_id === $appointment->workspace_id,
                    409,
                    'This appointment is linked to an inconsistent encounter.',
                );

                return $encounter;
            }

            abort_unless(
                in_array($appointment->status, ['confirmed', 'checked_in'], true),
                409,
                'This appointment is not ready for an encounter.',
            );

            /** @var Encounter $encounter */
            $encounter = $this->entries->createForPatientAndWorkspace(
                $request,
                new Encounter,
                $appointment->patient_id,
                $appointment->workspace_id,
            );
            $this->audit->record(
                $request,
                'clinical.record.create',
                'clinical_record',
                $encounter->record_id,
                workspaceId: $appointment->workspace_id,
            );

            return $encounter;
        });
    }
}
