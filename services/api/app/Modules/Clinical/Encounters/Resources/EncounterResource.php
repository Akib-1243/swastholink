<?php

declare(strict_types=1);

namespace App\Modules\Clinical\Encounters\Resources;

use App\Modules\Clinical\Encounters\Models\Encounter;
use App\Modules\Clinical\PatientRecords\Resources\ClinicalEntryResource;

/**
 * @mixin Encounter
 */
final class EncounterResource extends ClinicalEntryResource
{
    public function content(): array
    {
        /** @var Encounter $encounter */
        $encounter = $this->resource;

        return [
            'appointmentId' => $encounter->appointment_id,
            'encounterType' => $encounter->encounter_type,
            'facilityId' => $encounter->facility_id,
            'status' => $encounter->status()->value,
            'endedAt' => $encounter->ended_at?->toIso8601ZuluString(),
        ];
    }
}
