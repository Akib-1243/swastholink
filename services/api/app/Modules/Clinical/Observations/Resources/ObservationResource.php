<?php

declare(strict_types=1);

namespace App\Modules\Clinical\Observations\Resources;

use App\Modules\Clinical\Observations\Models\Observation;
use App\Modules\Clinical\PatientRecords\Resources\ClinicalEntryResource;

/**
 * @mixin Observation
 */
final class ObservationResource extends ClinicalEntryResource
{
    public function content(): array
    {
        /** @var Observation $observation */
        $observation = $this->resource;

        return [
            'encounterId' => $observation->encounter_id,
            'codeSystem' => $observation->code_system,
            'code' => $observation->code,
            'display' => $observation->display,
            'valueKind' => $observation->value_kind,
            'value' => $observation->value(),
            'unit' => $observation->unit,
            'unitCode' => $observation->unit_code,
            // What a laboratory added to its own value.
            'valueCodeSystem' => $observation->value_code_system,
            'valueCode' => $observation->value_code,
            'interpretation' => $observation->interpretation,
            'referenceRange' => $observation->reference_range,
        ];
    }
}
