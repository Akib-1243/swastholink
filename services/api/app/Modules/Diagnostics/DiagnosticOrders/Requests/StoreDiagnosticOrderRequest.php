<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\DiagnosticOrders\Requests;

use App\Modules\CareDelivery\CareEpisodes\Requests\CareRecordRequest;
use App\Modules\Diagnostics\DiagnosticOrders\Enums\DiagnosticOrderPriority;
use Illuminate\Validation\Rule;

/** `items` from the test catalogue, or only a `testName`. */
final class StoreDiagnosticOrderRequest extends CareRecordRequest
{
    public function rules(): array
    {
        return [
            'patientId' => ['required', 'uuid'],
            'testName' => ['required_without:items', 'string', 'max:255'],
            'items' => ['sometimes', 'required', 'array', 'list', 'max:20', 'prohibits:testName'],
            'items.*' => ['array:testId'],
            'items.*.testId' => ['required', 'uuid'],
            'performingWorkspaceId' => ['sometimes', 'nullable', 'uuid', 'prohibits:testName'],
            'priority' => ['sometimes', 'required', Rule::enum(DiagnosticOrderPriority::class)],
            'clinicalReason' => ['sometimes', 'nullable', 'string', 'max:2000'],
        ];
    }
}
