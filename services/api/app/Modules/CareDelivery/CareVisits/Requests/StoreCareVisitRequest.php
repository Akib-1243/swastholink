<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareVisits\Requests;

use App\Modules\CareDelivery\CareEpisodes\Requests\CareRecordRequest;
use App\Shared\Http\Timestamp;

final class StoreCareVisitRequest extends CareRecordRequest
{
    public function rules(): array
    {
        return [
            'episodeId' => ['required', 'uuid'],
            'professionalId' => ['required', 'uuid'],
            // A visit that has just taken place may still be added.
            'scheduledAt' => ['required', ...Timestamp::RULES, 'after:-1 day'],
        ];
    }
}
