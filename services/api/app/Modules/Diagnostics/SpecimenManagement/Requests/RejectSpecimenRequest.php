<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\SpecimenManagement\Requests;

use App\Modules\CareDelivery\CareEpisodes\Requests\ChangeCareStatusRequest;

final class RejectSpecimenRequest extends ChangeCareStatusRequest
{
    public function rules(): array
    {
        return [...parent::rules(), 'reasonCode' => ['required', ...self::CODE]];
    }
}
