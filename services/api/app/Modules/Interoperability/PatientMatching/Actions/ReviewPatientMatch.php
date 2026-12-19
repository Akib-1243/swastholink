<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\PatientMatching\Actions;

use App\Modules\Interoperability\PatientMatching\Enums\PatientMatchReviewStatus;
use App\Modules\Interoperability\PatientMatching\Models\PatientMatchReview;
use App\Modules\Platform\Identity\Models\User;

/**
 * A person decides an open match. The decision is recorded only: no records
 * are merged or moved automatically.
 */
final class ReviewPatientMatch
{
    public function handle(User $actor, PatientMatchReview $review, string $decision, int $version): PatientMatchReview
    {
        $review->step($version, PatientMatchReviewStatus::from($decision), fn (): array => ['reviewer_id' => $actor->id, 'reviewed_at' => now()]);

        return $review->refresh();
    }
}
