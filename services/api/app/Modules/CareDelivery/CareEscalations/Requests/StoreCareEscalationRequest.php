<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareEscalations\Requests;

use App\Modules\CareDelivery\CareEpisodes\Requests\CareRecordRequest;
use App\Modules\CareDelivery\CareEscalations\Enums\CareEscalationSeverity;
use Illuminate\Validation\Rule;

final class StoreCareEscalationRequest extends CareRecordRequest
{
    public function rules(): array
    {
        return [
            'episodeId' => ['required', 'uuid'],
            'reasonCode' => ['required', ...self::CODE],
            'severity' => ['required', Rule::enum(CareEscalationSeverity::class)],
            'assignedProfessionalId' => ['sometimes', 'nullable', 'uuid'],
        ];
    }
}
