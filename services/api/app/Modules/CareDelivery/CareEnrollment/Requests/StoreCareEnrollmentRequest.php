<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareEnrollment\Requests;

use App\Modules\CareDelivery\CareEpisodes\Requests\CareRecordRequest;

final class StoreCareEnrollmentRequest extends CareRecordRequest
{
    public function rules(): array
    {
        return ['programId' => ['required', 'uuid'], 'patientId' => ['required', 'uuid']];
    }
}
