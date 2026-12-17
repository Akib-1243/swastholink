<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\DiagnosticProcessing\Requests;

use App\Modules\CareDelivery\CareEpisodes\Requests\CareRecordRequest;
use App\Modules\Diagnostics\DiagnosticProcessing\Enums\ProcessingOutcome;
use App\Shared\Http\Timestamp;
use Illuminate\Validation\Rule;

final class StoreDiagnosticProcessingEventRequest extends CareRecordRequest
{
    public function rules(): array
    {
        return [
            'orderItemId' => ['required', 'uuid'],
            'step' => ['required', ...self::CODE],
            'outcome' => ['required', Rule::enum(ProcessingOutcome::class)],
            'note' => ['sometimes', 'nullable', 'string', 'max:2000'],
            'occurredAt' => ['sometimes', 'required', ...Timestamp::RULES, 'after:-30 days', 'before_or_equal:+5 minutes'],
        ];
    }
}
