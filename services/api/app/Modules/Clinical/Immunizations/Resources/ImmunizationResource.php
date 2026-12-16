<?php

declare(strict_types=1);

namespace App\Modules\Clinical\Immunizations\Resources;

use App\Modules\Clinical\Immunizations\Models\Immunization;
use App\Modules\Clinical\PatientRecords\Resources\ClinicalEntryResource;

/**
 * @mixin Immunization
 */
final class ImmunizationResource extends ClinicalEntryResource
{
    public function content(): array
    {
        /** @var Immunization $immunization */
        $immunization = $this->resource;

        return [
            'encounterId' => $immunization->encounter_id,
            'vaccineCodeSystem' => $immunization->vaccine_code_system,
            'vaccineCode' => $immunization->vaccine_code,
            'display' => $immunization->display,
            'doseNumber' => $immunization->dose_number,
            'lotNumber' => $immunization->lot_number,
            'administeredAt' => $immunization->administered_at->toIso8601ZuluString(),
            'administeredBy' => $immunization->administered_by,
            'siteCode' => $immunization->site_code,
            'routeCode' => $immunization->route_code,
            'status' => $immunization->status->value,
        ];
    }
}
