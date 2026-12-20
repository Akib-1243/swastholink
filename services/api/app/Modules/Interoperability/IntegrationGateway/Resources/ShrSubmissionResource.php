<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\IntegrationGateway\Resources;

use App\Modules\Interoperability\IntegrationGateway\Models\ShrSubmission;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * One request to send a patient's records to the SHR. It never holds the bundle.
 *
 * @mixin ShrSubmission
 */
final class ShrSubmissionResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var ShrSubmission $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'patientId' => $record->patient_id,
            'workspaceId' => $record->workspace_id,
            'requestedBy' => $record->requested_by,
            'status' => $record->status->value,
            'attempts' => $record->attempts,
            'resourceCount' => $record->resource_count,
            'bundleDigest' => $record->bundle_digest,
            'responseCode' => $record->response_code,
            'errorCode' => $record->error_code,
            'errorDetail' => $record->error_detail,
            'submittedAt' => $record->submitted_at?->toIso8601ZuluString(),
            'createdAt' => $record->created_at,
        ];
    }
}
