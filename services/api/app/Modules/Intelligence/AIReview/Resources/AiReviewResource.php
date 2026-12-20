<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\AIReview\Resources;

use App\Modules\Intelligence\AIReview\Models\AiReview;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin AiReview
 */
final class AiReviewResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var AiReview $review */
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
