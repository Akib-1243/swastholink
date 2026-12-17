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
        /** @var DataSubjectRequest $subjectRequest */
        $subjectRequest = $this->resource;

        return [
            'id' => $subjectRequest->id,
            'version' => $subjectRequest->version,
            'patientId' => $subjectRequest->patient_id,
            'requestType' => $subjectRequest->request_type->value,
            'status' => $subjectRequest->status->value,
            'note' => $subjectRequest->note,
            'resolvedAt' => $subjectRequest->resolved_at?->toIso8601ZuluString(),
            'createdAt' => $subjectRequest->created_at?->toIso8601ZuluString(),
        ];
    }
}
