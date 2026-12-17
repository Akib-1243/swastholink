<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\MedicationDispensing\Resources;

use App\Modules\CareDelivery\CareEpisodes\Resources\CareRecordResource;
use App\Modules\MedicationManagement\MedicationDispensing\Models\MedicationDispense;

final class MedicationDispenseResource extends CareRecordResource
{
    protected function content(): array
    {
        /** @var MedicationDispense $dispense */
        $dispense = $this->resource;

        return [
            'prescriptionId' => $dispense->item?->prescription_id,
            'prescriptionItemId' => $dispense->prescription_item_id,
            'patientId' => $dispense->patient_id,
            'workspaceId' => $dispense->workspace_id,
            'medicationId' => $dispense->medication_id,
            'medicationName' => $dispense->medication->label(),
            'quantity' => (float) $dispense->quantity,
            'unit' => $dispense->unit,
            'batchId' => $dispense->batch_id,
            'lotNumber' => $dispense->batch?->lot_number,
            'dispensedAt' => $dispense->dispensed_at->toIso8601ZuluString(),
            'professionalId' => $dispense->dispenser?->professional?->id,
        ];
    }
}
