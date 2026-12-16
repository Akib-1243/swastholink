<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Caregivers\Requests;

use App\Modules\CareDelivery\CareEpisodes\Requests\CareRecordRequest;

final class StoreCaregiverAssignmentRequest extends CareRecordRequest
{
    public function rules(): array
    {
        return [
            'episodeId' => ['required', 'uuid'],
            'professionalId' => ['required', 'uuid'],
            'roleCode' => ['required', ...self::CODE],
            'startsOn' => ['required', 'date_format:Y-m-d'],
            'endsOn' => ['sometimes', 'nullable', 'date_format:Y-m-d', 'after_or_equal:startsOn'],
        ];
    }
}
