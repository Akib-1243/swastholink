<?php

declare(strict_types=1);

namespace App\Modules\Clinical\ClinicalDecisionSupport\Resources;

use App\Modules\Clinical\ClinicalDecisionSupport\Models\ClinicalDecisionReview;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin ClinicalDecisionReview
 */
final class ClinicalDecisionReviewResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var ClinicalDecisionReview $review */
        $review = $this->resource;

        return [
            'id' => $review->id,
            'version' => $review->version,
            'recordId' => $review->record_id,
            'aiRequestId' => $review->ai_request_id,
            'ruleKey' => $review->rule_key,
            'recommendation' => $review->recommendation,
            'status' => $review->status->value,
            'reviewerId' => $review->reviewer_id,
            'reviewedAt' => $review->reviewed_at?->toIso8601ZuluString(),
            'decisionReason' => $review->decision_reason,
            'createdAt' => $review->created_at?->toIso8601ZuluString(),
            'updatedAt' => $review->updated_at?->toIso8601ZuluString(),
        ];
    }
}
