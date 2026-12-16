<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareEpisodes\Requests;

use App\Shared\Http\Timestamp;

final class StoreCareEpisodeRequest extends CareRecordRequest
{
    public function rules(): array
    {
        return [
            'patientId' => ['required', 'uuid'],
            'workspaceId' => ['required', 'uuid'],
            'title' => ['required', 'string', 'max:200'],
            'startsAt' => ['required', ...Timestamp::RULES, 'after:1900-01-01'],
            // The day the care is expected to end. Completing the episode replaces it.
            'endsAt' => ['sometimes', 'nullable', ...Timestamp::RULES, 'after_or_equal:startsAt'],
            'enrollmentId' => ['sometimes', 'nullable', 'uuid'],
            'leadProfessionalId' => ['sometimes', 'nullable', 'uuid'],
        ];
    }
}
