<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\MedicationSupport\Requests;

use App\Modules\CareDelivery\CareEpisodes\Requests\CareRecordRequest;
use App\Shared\Http\Timestamp;

final class StoreMedicationSupportTaskRequest extends CareRecordRequest
{
    public function rules(): array
    {
        return [
            'episodeId' => ['required', 'uuid'],
            'prescriptionItemId' => ['required', 'uuid'],
            'dueAt' => ['required', ...Timestamp::RULES, 'after:-1 day'],
        ];
    }
}
