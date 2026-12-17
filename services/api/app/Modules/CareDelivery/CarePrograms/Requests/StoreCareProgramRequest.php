<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CarePrograms\Requests;

use App\Modules\CareDelivery\CareEpisodes\Requests\CareRecordRequest;

final class StoreCareProgramRequest extends CareRecordRequest
{
    public function rules(): array
    {
        return [
            'workspaceId' => ['required', 'uuid'],
            'name' => ['required', 'string', 'max:200'],
            'description' => ['sometimes', 'nullable', 'string', 'max:5000'],
            'conditionCode' => ['sometimes', 'nullable', 'string', 'max:64'],
        ];
    }
}
