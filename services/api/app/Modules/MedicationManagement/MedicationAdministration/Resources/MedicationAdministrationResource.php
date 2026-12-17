<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\MedicationAdministration\Resources;

use App\Modules\CareDelivery\CareEpisodes\Resources\CareRecordResource;
use App\Modules\MedicationManagement\MedicationAdministration\Models\MedicationAdministration;

final class MedicationAdministrationResource extends CareRecordResource
{
    protected function content(): array
    {
        /** @var MedicationAdministration $administration */
        $administration = $this->resource;

        return [
            'prescriptionId' => $administration->item->prescription_id,
            'prescriptionItemId' => $administration->prescription_item_id,
            'medicationName' => $administration->item->medication_name,
            'patientId' => $administration->patientId(),
            'workspaceId' => $administration->workspaceId(),
            'professionalId' => $administration->administrator?->professional?->id,
            'scheduledAt' => $administration->scheduled_at?->toIso8601ZuluString(),
            'administeredAt' => $administration->administered_at?->toIso8601ZuluString(),
            'doseText' => $administration->dose_text,
            'reasonCode' => $administration->reason_code,
        ];
    }
}
