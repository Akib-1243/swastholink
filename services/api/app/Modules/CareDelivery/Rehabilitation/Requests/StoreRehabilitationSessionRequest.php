<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Rehabilitation\Requests;

use App\Modules\CareDelivery\CareEpisodes\Requests\CareRecordRequest;
use App\Shared\Http\Timestamp;

final class StoreRehabilitationSessionRequest extends CareRecordRequest
{
    public function rules(): array
    {
        return [
            'episodeId' => ['required', 'uuid'],
            'professionalId' => ['required', 'uuid'],
            'scheduledAt' => ['required', ...Timestamp::RULES, 'after:-1 day'],
        ];
    }
}
