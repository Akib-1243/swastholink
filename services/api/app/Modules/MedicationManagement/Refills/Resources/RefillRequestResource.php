<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\Refills\Resources;

use App\Modules\CareDelivery\CareEpisodes\Resources\CareRecordResource;
use App\Modules\MedicationManagement\Refills\Models\RefillRequest;

final class RefillRequestResource extends CareRecordResource
{
    protected function content(): array
    {
        /** @var RefillRequest $refill */
        $refill = $this->resource;

        return [
            'prescriptionId' => $refill->item->prescription_id,
            'prescriptionItemId' => $refill->prescription_item_id,
            'medicationName' => $refill->item->medication_name,
            'patientId' => $refill->patientId(),
            'workspaceId' => $refill->workspaceId(),
            'pharmacyWorkspaceId' => $refill->pharmacy_workspace_id,
            'requestedAt' => $refill->requested_at->toIso8601ZuluString(),
            'answeredAt' => $refill->answered_at?->toIso8601ZuluString(),
            'reasonCode' => $refill->reason_code,
        ];
    }
}
