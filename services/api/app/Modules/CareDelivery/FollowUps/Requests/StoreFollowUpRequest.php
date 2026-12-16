<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\FollowUps\Requests;

use App\Modules\CareDelivery\CareEpisodes\Requests\CareRecordRequest;

final class StoreFollowUpRequest extends CareRecordRequest
{
    public function rules(): array
    {
        return [
            'patientId' => ['required', 'uuid'],
            'workspaceId' => ['required', 'uuid'],
            'episodeId' => ['sometimes', 'nullable', 'uuid'],
            'sourceEncounterId' => ['sometimes', 'nullable', 'uuid'],
            'reason' => ['sometimes', 'nullable', 'string', 'max:2000'],
            'dueOn' => ['required', 'date_format:Y-m-d', 'after_or_equal:yesterday'],
        ];
    }
}
