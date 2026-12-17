<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\Imaging\Requests;

use App\Modules\CareDelivery\CareEpisodes\Requests\CareRecordRequest;
use App\Modules\Diagnostics\Imaging\Enums\ImagingModality;
use App\Modules\Diagnostics\Imaging\Models\ImagingStudy;
use Illuminate\Validation\Rule;

final class StoreImagingStudyRequest extends CareRecordRequest
{
    public function rules(): array
    {
        return [
            'orderItemId' => ['required', 'uuid'],
            'modality' => ['required', Rule::enum(ImagingModality::class)],
            'bodySite' => ['sometimes', 'nullable', 'string', 'max:120'],
            // The number from the hospital's imaging system, in DICOM form.
            'studyUid' => ['sometimes', 'nullable', 'string', 'max:64', 'regex:/^[0-2](\.(0|[1-9]\d*))+$/D', Rule::unique(ImagingStudy::class, 'study_uid')],
        ];
    }
}
