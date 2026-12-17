<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareEnrollment\Resources;

use App\Modules\CareDelivery\CareEnrollment\Models\CareEnrollment;
use App\Modules\CareDelivery\CareEpisodes\Resources\CareRecordResource;

final class CareEnrollmentResource extends CareRecordResource
{
    protected function content(): array
    {
        /** @var CareEnrollment $enrollment */
        $enrollment = $this->resource;

        return [
            'programId' => $enrollment->program_id,
            'programName' => $enrollment->program->name,
            'patientId' => $enrollment->patient_id,
            'workspaceId' => $enrollment->workspaceId(),
            'enrolledAt' => $enrollment->enrolled_at->toIso8601ZuluString(),
            'endedAt' => $enrollment->ended_at?->toIso8601ZuluString(),
            'endReasonCode' => $enrollment->end_reason_code,
        ];
    }
}
