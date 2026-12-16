<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\MedicationAdministration\Requests;

use App\Modules\CareDelivery\CareEpisodes\Requests\CareRecordRequest;
use App\Shared\Http\Timestamp;

/** Send `scheduledAt` to plan a dose, or `administeredAt` for a dose that was just given. */
final class StoreMedicationAdministrationRequest extends CareRecordRequest
{
    public function rules(): array
    {
        return [
            'prescriptionItemId' => ['required', 'uuid'],
            'scheduledAt' => ['required_without:administeredAt', 'prohibits:administeredAt', ...Timestamp::RULES, 'after:-1 day'],
            'administeredAt' => ['sometimes', 'required', ...Timestamp::RULES, 'after:1900-01-01', 'before_or_equal:+5 minutes'],
            'doseText' => ['sometimes', 'required', 'string', 'max:255'],
        ];
    }
}
