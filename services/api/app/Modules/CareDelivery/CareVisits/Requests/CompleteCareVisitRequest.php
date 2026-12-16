<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareVisits\Requests;

use App\Modules\CareDelivery\CareEpisodes\Requests\ChangeCareStatusRequest;

final class CompleteCareVisitRequest extends ChangeCareStatusRequest
{
    public function rules(): array
    {
        return [...parent::rules(), 'encounterId' => ['sometimes', 'nullable', 'uuid']];
    }
}
