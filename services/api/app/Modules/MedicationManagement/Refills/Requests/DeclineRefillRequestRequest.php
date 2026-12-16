<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\Refills\Requests;

use App\Modules\CareDelivery\CareEpisodes\Requests\ChangeCareStatusRequest;

final class DeclineRefillRequestRequest extends ChangeCareStatusRequest
{
    public function rules(): array
    {
        return [...parent::rules(), 'reasonCode' => ['required', ...self::CODE]];
    }
}
