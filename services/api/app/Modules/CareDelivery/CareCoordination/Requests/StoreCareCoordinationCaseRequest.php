<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareCoordination\Requests;

use App\Modules\CareDelivery\CareEpisodes\Requests\CareRecordRequest;

final class StoreCareCoordinationCaseRequest extends CareRecordRequest
{
    public function rules(): array
    {
        return [
            'patientId' => ['required', 'uuid'],
            'workspaceId' => ['required', 'uuid'],
            'episodeId' => ['sometimes', 'nullable', 'uuid'],
            'coordinatorProfessionalId' => ['required', 'uuid'],
            'summary' => ['sometimes', 'nullable', 'string', 'max:5000'],
        ];
    }
}
