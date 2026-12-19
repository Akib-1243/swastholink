<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Reviews\Actions;

use App\Modules\HealthcareAccess\Reviews\Models\Review;
use App\Modules\HealthcareAccess\Reviews\Models\ReviewReport;
use App\Modules\Platform\Identity\Models\User;

/** Anyone signed in may report a published review once; the provider or the platform decides. */
final class ReportReview
{
    public function handle(User $actor, string $reviewId, string $reasonCode, ?string $details): ReviewReport
    {
        $review = Review::query()->whereKey($reviewId)->where('moderation_status', 'published')->firstOrFail();
        abort_if($review->author_id === $actor->id, 422, 'You cannot report your own review.');
        abort_if(ReviewReport::query()->where('review_id', $review->id)->where('reported_by', $actor->id)->where('status', 'open')->exists(),
            409, 'You have already reported this review.');

        return ReviewReport::query()->create([
            'review_id' => $review->id,
            'reported_by' => $actor->id,
            'reason_code' => $reasonCode,
            'details' => $details,
            'status' => 'open',
        ])->refresh();
    }
}
