<?php

declare(strict_types=1);

namespace App\Modules\Clinical\Allergies\Resources;

use App\Modules\Clinical\Allergies\Models\Allergy;
use App\Modules\Clinical\PatientRecords\Resources\ClinicalEntryResource;

/**
 * @mixin Allergy
 */
final class AllergyResource extends ClinicalEntryResource
{
    public function content(): array
    {
        /** @var Allergy $allergy */
        $allergy = $this->resource;

        return [
            'substance' => $allergy->substance,
            'reaction' => $allergy->reaction,
            'criticality' => $allergy->criticality,
            'clinicalStatus' => $allergy->clinical_status->value,
        ];
    }
}
