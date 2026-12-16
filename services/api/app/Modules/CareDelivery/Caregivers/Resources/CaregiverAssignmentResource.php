<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Caregivers\Resources;

use App\Modules\CareDelivery\CareEpisodes\Resources\CareRecordResource;
use App\Modules\CareDelivery\Caregivers\Models\CaregiverAssignment;

final class CaregiverAssignmentResource extends CareRecordResource
{
    protected function content(): array
    {
        /** @var CaregiverAssignment $assignment */
        $assignment = $this->resource;

        return [
            'episodeId' => $assignment->episode_id,
            'patientId' => $assignment->patientId(),
            'workspaceId' => $assignment->workspaceId(),
            'professionalId' => $assignment->caregiver?->professional?->id,
            'professionalName' => $assignment->caregiver?->professional?->public_name,
            'roleCode' => $assignment->role_code,
            'startsOn' => $assignment->starts_on->toDateString(),
            'endsOn' => $assignment->ends_on?->toDateString(),
        ];
    }
}
