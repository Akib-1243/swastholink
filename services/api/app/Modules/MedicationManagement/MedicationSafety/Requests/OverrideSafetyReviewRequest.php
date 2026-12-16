<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\MedicationSafety\Requests;

use App\Modules\CareDelivery\CareEpisodes\Requests\ChangeCareStatusRequest;

final class OverrideSafetyReviewRequest extends ChangeCareStatusRequest
{
    public function rules(): array
    {
        return [...parent::rules(), 'overrideReason' => ['required', 'string', 'max:2000']];
    }
}
