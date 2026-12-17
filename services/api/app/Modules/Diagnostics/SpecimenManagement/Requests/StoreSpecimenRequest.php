<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\SpecimenManagement\Requests;

use App\Modules\CareDelivery\CareEpisodes\Requests\CareRecordRequest;

final class StoreSpecimenRequest extends CareRecordRequest
{
    public function rules(): array
    {
        return ['orderItemId' => ['required', 'uuid'], 'specimenType' => ['sometimes', 'nullable', 'string', 'max:100']];
    }
}
