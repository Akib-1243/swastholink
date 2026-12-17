<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\PreventiveHealth\Requests;

use App\Modules\CareDelivery\CareEpisodes\Requests\CareRecordRequest;

final class StorePreventiveHealthPlanRequest extends CareRecordRequest
{
    public function rules(): array
    {
        return [
            'patientId' => ['required', 'uuid'],
            'workspaceId' => ['required', 'uuid'],
            'interventionCode' => ['required', ...self::CODE],
            'title' => ['required', 'string', 'max:200'],
            // The day may have passed: an overdue vaccine is still due.
            'dueOn' => ['sometimes', 'nullable', 'date_format:Y-m-d', 'after:-5 years', 'before:+20 years'],
        ];
    }
}
