<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\Laboratory\Requests;

use App\Modules\CareDelivery\CareEpisodes\Requests\CareRecordRequest;

final class StoreLaboratoryWorkItemRequest extends CareRecordRequest
{
    public function rules(): array
    {
        return [
            'orderItemId' => ['required', 'uuid'],
            'specimenId' => ['sometimes', 'nullable', 'uuid'],
            'bench' => ['sometimes', 'nullable', 'string', 'max:64'],
            'assignedProfessionalId' => ['sometimes', 'nullable', 'uuid'],
        ];
    }
}
