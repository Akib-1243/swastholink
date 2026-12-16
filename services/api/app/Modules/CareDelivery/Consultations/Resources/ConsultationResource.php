<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Consultations\Resources;

use App\Modules\CareDelivery\CareEpisodes\Resources\CareRecordResource;
use App\Modules\CareDelivery\Consultations\Models\Consultation;

final class ConsultationResource extends CareRecordResource
{
    protected function content(): array
    {
        /** @var Consultation $consultation */
        $consultation = $this->resource;

        return [
            'patientId' => $consultation->patientId(),
            'workspaceId' => $consultation->workspaceId(),
            'encounterId' => $consultation->encounter_id,
            'appointmentId' => $consultation->appointment_id,
            'modality' => $consultation->modality->value,
        ];
    }
}
