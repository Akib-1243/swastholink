<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\PatientEngagement\Requests;

use App\Modules\CareDelivery\CareEpisodes\Requests\CareRecordRequest;
use App\Modules\CareDelivery\PatientEngagement\Enums\EngagementChannel;
use App\Shared\Http\Timestamp;
use Illuminate\Validation\Rule;

final class StorePatientEngagementEventRequest extends CareRecordRequest
{
    public function rules(): array
    {
        return [
            'patientId' => ['required', 'uuid'],
            'workspaceId' => ['required', 'uuid'],
            'channel' => ['required', Rule::enum(EngagementChannel::class)],
            'eventType' => ['required', ...self::CODE],
            'occurredAt' => ['required', ...Timestamp::RULES, 'after:1900-01-01', 'before_or_equal:+5 minutes'],
        ];
    }
}
