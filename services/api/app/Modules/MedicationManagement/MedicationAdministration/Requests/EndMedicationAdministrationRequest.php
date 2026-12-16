<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\MedicationAdministration\Requests;

use App\Modules\CareDelivery\CareEpisodes\Requests\ChangeCareStatusRequest;

/** A dose that was not given, or a wrong entry, always has a reason. */
final class EndMedicationAdministrationRequest extends ChangeCareStatusRequest
{
    public function rules(): array
    {
        return [...parent::rules(), 'reasonCode' => ['required', ...self::CODE]];
    }
}
