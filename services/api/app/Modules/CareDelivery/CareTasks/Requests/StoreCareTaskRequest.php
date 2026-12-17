<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareTasks\Requests;

use App\Modules\CareDelivery\CareEpisodes\Requests\CareRecordRequest;
use App\Shared\Http\Timestamp;

final class StoreCareTaskRequest extends CareRecordRequest
{
    public function rules(): array
    {
        return [
            'episodeId' => ['required', 'uuid'],
            'title' => ['required', 'string', 'max:200'],
            'details' => ['sometimes', 'nullable', 'string', 'max:5000'],
            'dueAt' => ['sometimes', 'nullable', ...Timestamp::RULES, 'after:-1 day'],
            'assignedProfessionalId' => ['sometimes', 'nullable', 'uuid'],
        ];
    }
}
