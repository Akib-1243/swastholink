<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Assistance\Resources;

use App\Modules\Intelligence\Assistance\Models\IntelligenceReview;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin IntelligenceReview
 */
final class IntelligenceReviewResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var IntelligenceReview $review */
        $review = $this->resource;

        return [
            'id' => $review->id,
            'outputId' => $review->output_id,
            'reviewerId' => $review->reviewer_id,
            'decision' => $review->decision,
            'comment' => $review->comment,
            'reviewedAt' => $review->reviewed_at?->toIso8601ZuluString(),
        ];
    }
}
