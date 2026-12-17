<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\Refills\Requests;

use App\Modules\CareDelivery\CareEpisodes\Requests\CareRecordRequest;

final class StoreRefillRequestRequest extends CareRecordRequest
{
    public function rules(): array
    {
        return ['prescriptionItemId' => ['required', 'uuid'], 'pharmacyWorkspaceId' => ['sometimes', 'nullable', 'uuid']];
    }
}
