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
            'display' => $immunization->display,
            'clinicalStatus' => $immunization->clinical_status->value,
            'codingSystem' => $immunization->coding_system,
            'code' => $immunization->code,
            'lotNumber' => $immunization->lot_number,
            'manufacturer' => $immunization->manufacturer,
            'site' => $immunization->site,
            'route' => $immunization->route,
        ];
    }
}
