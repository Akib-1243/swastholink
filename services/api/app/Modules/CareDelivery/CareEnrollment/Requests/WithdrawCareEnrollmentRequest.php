<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareEnrollment\Requests;

use App\Modules\CareDelivery\CareEpisodes\Requests\ChangeCareStatusRequest;

final class WithdrawCareEnrollmentRequest extends ChangeCareStatusRequest
{
    public function rules(): array
    {
        return [...parent::rules(), 'endReasonCode' => ['required', ...self::CODE]];
    }
}
