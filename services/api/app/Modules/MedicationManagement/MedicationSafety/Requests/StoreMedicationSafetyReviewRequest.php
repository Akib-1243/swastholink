<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\MedicationSafety\Requests;

use App\Modules\CareDelivery\CareEpisodes\Requests\CareRecordRequest;
use App\Modules\MedicationManagement\MedicationSafety\Enums\SafetyAlertSeverity;
use Illuminate\Validation\Rule;

final class StoreMedicationSafetyReviewRequest extends CareRecordRequest
{
    public function rules(): array
    {
        return [
            'prescriptionId' => ['required', 'uuid'],
            'prescriptionItemId' => ['sometimes', 'nullable', 'uuid'],
            'alertCode' => ['required', ...self::CODE],
            'severity' => ['required', Rule::enum(SafetyAlertSeverity::class)],
        ];
    }
}
