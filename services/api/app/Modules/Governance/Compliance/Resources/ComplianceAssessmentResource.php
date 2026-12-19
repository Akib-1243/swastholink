<?php

declare(strict_types=1);

namespace App\Modules\Governance\Compliance\Resources;

use App\Modules\Governance\Compliance\Models\ComplianceAssessment;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A compliance assessment as the API returns it. Hashes and secrets are never returned.
 *
 * @mixin ComplianceAssessment
 */
final class ComplianceAssessmentResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var ComplianceAssessment $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'workspaceId' => $record->workspace_id,
            'framework' => $record->framework,
            'assessorId' => $record->assessor_id,
            'assessedAt' => $record->assessed_at?->toIso8601ZuluString(),
            'result' => $record->result,
            'documentId' => $record->document_id,
            'status' => $record->status->value,
            'version' => $record->version,
            'createdAt' => $record->created_at,
            'updatedAt' => $record->updated_at,
        ];
    }
}
