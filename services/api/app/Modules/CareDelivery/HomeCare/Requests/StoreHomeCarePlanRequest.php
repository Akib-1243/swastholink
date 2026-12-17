<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\HomeCare\Requests;

use App\Modules\CareDelivery\CareEpisodes\Requests\CareRecordRequest;

final class StoreHomeCarePlanRequest extends CareRecordRequest
{
    public function rules(): array
    {
        return [
            'episodeId' => ['required', 'uuid'],
            'instructions' => ['required', 'string', 'max:10000'],
            // How to get in, for example which bell to ring. Stored encrypted.
            'accessNotes' => ['sometimes', 'nullable', 'string', 'max:2000'],
        ];
    }
}
