<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Assistance\Resources;

use App\Modules\Intelligence\Assistance\Models\IntelligenceRequest;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin IntelligenceRequest
 */
final class IntelligenceRequestResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var IntelligenceRequest $row */
        $row = $this->resource;

        return [
            'id' => $row->id,
            'requesterId' => $row->requester_id,
            'patientId' => $row->patient_id,
            'documentId' => $row->document_id,
            'documentVersion' => $row->document_version,
            'taskType' => $row->task_type,
            'mode' => $row->mode,
            'status' => $row->status,
            'modelKey' => $row->model_key,
            'errorCode' => $row->error_code,
            'version' => $row->version,
            'finishedAt' => $row->finished_at?->toIso8601ZuluString(),
            'createdAt' => $row->created_at?->toIso8601ZuluString(),
        ];
    }
}
