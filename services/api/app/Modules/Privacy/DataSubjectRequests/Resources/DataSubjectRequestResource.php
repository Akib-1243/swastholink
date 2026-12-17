<?php

declare(strict_types=1);

namespace App\Modules\Privacy\DataSubjectRequests\Resources;

use App\Modules\Privacy\DataSubjectRequests\Models\DataSubjectRequest;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin DataSubjectRequest
 */
final class DataSubjectRequestResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var DataSubjectRequest $data */
        $data = $this->resource;

        return [
            'id' => $data->id,
            'patientId' => $data->patient_id,
            'requestType' => $data->request_type->value,
            'details' => $data->details,
            'status' => $data->status->value,
            'dueAt' => $data->due_at->toIso8601ZuluString(),
            'reasonCode' => $data->reason_code,
            'resolvedAt' => $data->resolved_at?->toIso8601ZuluString(),
            'createdAt' => $data->created_at?->toIso8601ZuluString(),
        ];
    }
}
