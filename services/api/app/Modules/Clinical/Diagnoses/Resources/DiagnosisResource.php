<?php

declare(strict_types=1);

namespace App\Modules\Clinical\Diagnoses\Resources;

use App\Modules\Clinical\Diagnoses\Models\Diagnosis;
use App\Modules\Clinical\PatientRecords\Resources\ClinicalEntryResource;

/**
 * @mixin Diagnosis
 */
final class DiagnosisResource extends ClinicalEntryResource
{
    public function content(): array
    {
        /** @var Diagnosis $diagnosis */
        $diagnosis = $this->resource;

        return [
            'encounterId' => $diagnosis->encounter_id,
            'codingSystem' => $diagnosis->coding_system,
            'code' => $diagnosis->code,
            'display' => $diagnosis->display,
            'clinicalStatus' => $diagnosis->clinical_status->value,
        ];
    }
}
