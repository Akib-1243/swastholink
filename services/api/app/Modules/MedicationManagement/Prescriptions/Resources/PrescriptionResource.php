<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\Prescriptions\Resources;

use App\Modules\Clinical\PatientRecords\Resources\ClinicalEntryResource;
use App\Modules\MedicationManagement\Prescriptions\Models\Prescription;

final class PrescriptionResource extends ClinicalEntryResource
{
    public function content(): array
    {
        /** @var Prescription $item */
        $item = $this->resource;

        return ['medication' => $item->medication, 'instructions' => $item->instructions, 'cancelled' => $item->cancelled];
    }
}
