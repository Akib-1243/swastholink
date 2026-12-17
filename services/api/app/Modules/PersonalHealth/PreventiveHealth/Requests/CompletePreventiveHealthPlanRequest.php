<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\PreventiveHealth\Requests;

use App\Modules\CareDelivery\CareEpisodes\Requests\ChangeCareStatusRequest;

final class CompletePreventiveHealthPlanRequest extends ChangeCareStatusRequest
{
    public function rules(): array
    {
        // The medical record that shows it was done, for example the immunization.
        return [...parent::rules(), 'recordId' => ['sometimes', 'nullable', 'uuid']];
    }
}
