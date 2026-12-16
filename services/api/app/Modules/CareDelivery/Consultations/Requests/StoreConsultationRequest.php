<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Consultations\Requests;

use App\Modules\CareDelivery\CareEpisodes\Requests\CareRecordRequest;
use App\Modules\CareDelivery\Consultations\Enums\ConsultationModality;
use Illuminate\Validation\Rule;

final class StoreConsultationRequest extends CareRecordRequest
{
    public function rules(): array
    {
        return [
            'encounterId' => ['required', 'uuid'],
            'appointmentId' => ['sometimes', 'nullable', 'uuid'],
            'modality' => ['required', Rule::enum(ConsultationModality::class)],
        ];
    }
}
