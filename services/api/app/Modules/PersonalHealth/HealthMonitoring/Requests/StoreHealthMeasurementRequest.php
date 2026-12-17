<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\HealthMonitoring\Requests;

use App\Modules\CareDelivery\CareEpisodes\Requests\CareRecordRequest;
use App\Modules\PersonalHealth\HealthMonitoring\Enums\MeasurementSource;
use App\Shared\Http\Timestamp;
use Illuminate\Validation\Rule;

final class StoreHealthMeasurementRequest extends CareRecordRequest
{
    public function rules(): array
    {
        $number = ['numeric', 'decimal:0,3', 'between:-1000000,1000000'];

        return [
            'value' => ['required', ...$number],
            // The lower number of a blood pressure.
            'valueSecond' => ['sometimes', 'nullable', ...$number],
            'measuredAt' => ['required', ...Timestamp::RULES, 'after:-30 days', 'before_or_equal:+5 minutes'],
            'source' => ['sometimes', Rule::enum(MeasurementSource::class)],
            'deviceLabel' => ['sometimes', 'nullable', 'prohibited_unless:source,device', 'string', 'max:120'],
        ];
    }
}
