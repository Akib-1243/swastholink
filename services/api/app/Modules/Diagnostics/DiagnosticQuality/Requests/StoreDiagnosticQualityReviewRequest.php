<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\DiagnosticQuality\Requests;

use App\Modules\CareDelivery\CareEpisodes\Requests\CareRecordRequest;
use App\Modules\Diagnostics\DiagnosticQuality\Enums\QualityOutcome;
use Illuminate\Validation\Rule;

final class StoreDiagnosticQualityReviewRequest extends CareRecordRequest
{
    public function rules(): array
    {
        return [
            'reportId' => ['required', 'uuid'],
            'outcome' => ['required', Rule::enum(QualityOutcome::class)],
            'comment' => ['sometimes', 'nullable', 'string', 'max:2000'],
        ];
    }
}
