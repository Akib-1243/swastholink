<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Rehabilitation\Requests;

use App\Modules\CareDelivery\CareEpisodes\Requests\ChangeCareStatusRequest;

final class CompleteRehabilitationSessionRequest extends ChangeCareStatusRequest
{
    public function rules(): array
    {
        return [...parent::rules(), 'noteRecordId' => ['sometimes', 'nullable', 'uuid']];
    }
}
