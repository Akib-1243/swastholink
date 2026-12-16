<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\MedicationSupport\Resources;

use App\Modules\CareDelivery\CareEpisodes\Resources\CareRecordResource;
use App\Modules\CareDelivery\MedicationSupport\Models\MedicationSupportTask;

final class MedicationSupportTaskResource extends CareRecordResource
{
    protected function content(): array
    {
        /** @var MedicationSupportTask $task */
        $task = $this->resource;

        return [
            'episodeId' => $task->episode_id,
            'patientId' => $task->patientId(),
            'workspaceId' => $task->workspaceId(),
            'prescriptionItemId' => $task->prescription_item_id,
            'medicationName' => $task->item->medication_name,
            'doseText' => $task->item->dose_text,
            'dueAt' => $task->due_at->toIso8601ZuluString(),
            'confirmedAt' => $task->confirmed_at?->toIso8601ZuluString(),
            'confirmedByProfessionalId' => $task->confirmer?->professional?->id,
        ];
    }
}
