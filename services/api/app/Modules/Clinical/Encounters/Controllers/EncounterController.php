<?php

declare(strict_types=1);

namespace App\Modules\Clinical\Encounters\Controllers;

use App\Modules\Clinical\Encounters\Actions\CompleteEncounter;
use App\Modules\Clinical\Encounters\Actions\StartEncounter;
use App\Modules\Clinical\Encounters\Models\Encounter;
use App\Modules\Clinical\Encounters\Requests\CompleteEncounterRequest;
use App\Modules\Clinical\Encounters\Requests\StoreEncounterRequest;
use App\Modules\Clinical\Encounters\Resources\EncounterResource;
use App\Modules\Clinical\PatientRecords\Controllers\ClinicalEntryController;
use App\Modules\Clinical\PatientRecords\Models\ClinicalEntry;
use Illuminate\Http\JsonResponse;

final class EncounterController extends ClinicalEntryController
{
    public function store(StoreEncounterRequest $request, StartEncounter $startFromAppointment): JsonResponse
    {
        if ($request->validated('appointmentId') !== null) {
            $encounter = $startFromAppointment->handle($request);

            return $this->respond($request, $encounter, $encounter->wasRecentlyCreated ? 201 : 200);
        }

        return $this->create($request);
    }

    public function complete(CompleteEncounterRequest $request, string $id, CompleteEncounter $action): JsonResponse
    {
        $encounter = $this->find($request, $id);
        $action->handle($request, $encounter);
        $this->audit->record($request, 'clinical.encounter.complete', 'clinical_record', $encounter->record_id, workspaceId: $encounter->record?->workspace_id);

        return $this->respond($request, $encounter);
    }

    public function amend(StoreEncounterRequest $request, string $id): JsonResponse
    {
        return $this->correct($request, $id);
    }

    protected function entry(): ClinicalEntry
    {
        return new Encounter;
    }

    protected function resource(): string
    {
        return EncounterResource::class;
    }
}
