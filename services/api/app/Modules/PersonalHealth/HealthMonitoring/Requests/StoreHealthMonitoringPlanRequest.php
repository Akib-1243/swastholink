<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\HealthMonitoring\Requests;

use App\Modules\CareDelivery\CareEpisodes\Requests\CareRecordRequest;

final class StoreHealthMonitoringPlanRequest extends CareRecordRequest
{
    public function rules(): array
    {
        $target = ['sometimes', 'nullable', 'numeric', 'decimal:0,3', 'between:-1000000,1000000'];

        return [
            'patientId' => ['required', 'uuid'],
            'workspaceId' => ['required', 'uuid'],
            'metricCode' => ['required', ...self::CODE],
            'frequencyText' => ['required', 'string', 'max:120'],
            'unitCode' => ['required', 'string', 'max:32'],
            'startsOn' => ['required', 'date_format:Y-m-d', 'after:-1 year'],
            'endsOn' => ['sometimes', 'nullable', 'date_format:Y-m-d', 'after_or_equal:startsOn'],
            'targetLow' => $target,
            'targetHigh' => [...$target, ...($this->input('targetLow') === null ? [] : ['gte:targetLow'])],
        ];
    }
}
