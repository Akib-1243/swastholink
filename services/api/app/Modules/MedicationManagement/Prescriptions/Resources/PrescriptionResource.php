<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\Prescriptions\Resources;

use App\Modules\Clinical\PatientRecords\Resources\ClinicalEntryResource;
use App\Modules\MedicationManagement\Prescriptions\Models\Prescription;
use App\Modules\MedicationManagement\Prescriptions\Models\PrescriptionItem;

final class PrescriptionResource extends ClinicalEntryResource
{
    public function content(): array
    {
        /** @var Prescription $item */
        $item = $this->resource;

        return [
            'encounterId' => $item->encounter_id,
            'medication' => $item->medication,
            'instructions' => $item->instructions,
            'cancelled' => $item->cancelled,
            'validUntil' => $item->valid_until?->toDateString(),
            'items' => $item->items->map(fn (PrescriptionItem $line): array => [
                'id' => $line->id,
                'position' => $line->position,
                'medicationId' => $line->medication_id,
                'medicationName' => $line->medication_name,
                'doseQuantity' => $line->dose_quantity === null ? null : (float) $line->dose_quantity,
                'doseUnit' => $line->dose_unit,
                'doseText' => $line->dose_text,
                'routeCode' => $line->route_code,
                'frequencyText' => $line->frequency_text,
                'asNeeded' => $line->as_needed,
                'durationDays' => $line->duration_days,
                'quantity' => $line->quantity === null ? null : (float) $line->quantity,
                'quantityUnit' => $line->quantity_unit,
                'refillsAllowed' => $line->refills_allowed,
                'substitutionAllowed' => $line->substitution_allowed,
                'instructions' => $line->instructions,
            ])->all(),
        ];
    }
}
