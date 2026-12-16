<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\FollowUps\Requests;

use App\Modules\CareDelivery\CareEpisodes\Requests\ChangeCareStatusRequest;

final class BookFollowUpRequest extends ChangeCareStatusRequest
{
    public function rules(): array
    {
        return [...parent::rules(), 'appointmentId' => ['required', 'uuid']];
    }
}
