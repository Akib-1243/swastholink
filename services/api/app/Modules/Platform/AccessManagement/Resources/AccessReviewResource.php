<?php

declare(strict_types=1);

namespace App\Modules\Platform\AccessManagement\Resources;

use App\Modules\Platform\AccessManagement\Models\AccessReview;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin AccessReview
 */
final class AccessReviewResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var AccessReview $review */
        $review = $this->resource;

        return [
            'id' => $review->id,
            'workspaceId' => $review->workspace_id,
            'membershipId' => $review->membership_id,
            'memberName' => $review->membership?->user?->name,
            'reviewerName' => $review->reviewer?->name,
            'decision' => $review->decision->value,
            'comment' => $review->comment,
            'reviewedAt' => $review->reviewed_at->toIso8601ZuluString(),
            'version' => $review->version,
        ];
    }
}
