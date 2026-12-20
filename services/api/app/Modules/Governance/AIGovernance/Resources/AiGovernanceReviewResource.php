<?php

declare(strict_types=1);

namespace App\Modules\Governance\AIGovernance\Resources;

use App\Modules\Governance\AIGovernance\Models\AiGovernanceReview;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin AiGovernanceReview
 */
final class AiGovernanceReviewResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var AiGovernanceReview $review */
        $review = $this->resource;

        return [
            'id' => $review->id,
            'taskType' => $review->task_type,
            'modelKey' => $review->model_key,
            'policyVersion' => $review->policy_version,
            'reviewerId' => $review->reviewer_id,
            'decision' => $review->decision,
            'revision' => $review->revision,
            'comment' => $review->comment,
            'reviewedAt' => $review->reviewed_at?->toIso8601ZuluString(),
            'validUntil' => $review->valid_until?->toIso8601ZuluString(),
        ];
    }
}
