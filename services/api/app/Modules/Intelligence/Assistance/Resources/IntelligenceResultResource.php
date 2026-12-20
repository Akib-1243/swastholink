<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Assistance\Resources;

use App\Modules\Intelligence\Assistance\Models\IntelligenceResult;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin IntelligenceResult
 */
final class IntelligenceResultResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var IntelligenceResult $result */
        $result = $this->resource;

        return [
            'id' => $result->id,
            'aiRequestId' => $result->ai_request_id,
            'reviewStatus' => $result->review_status,
            'version' => $result->version,
            'generatedAt' => $result->generated_at?->toIso8601ZuluString(),
            'expiresAt' => $result->expires_at?->toIso8601ZuluString(),
            'outputDocumentId' => $result->output_document_id,
            'safetyOutcome' => $result->safety_outcome,
        ];
    }
}
