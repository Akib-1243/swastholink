<?php

declare(strict_types=1);

namespace App\Modules\Clinical\ClinicalDecisionSupport\Policies;

use App\Modules\Clinical\ClinicalDecisionSupport\Models\ClinicalDecisionReview;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Privacy\ConsentManagement\Services\ConsentEvaluationService;

final class ClinicalDecisionReviewPolicy
{
    public function __construct(private ConsentEvaluationService $consent) {}

    public function decide(User $actor, ClinicalDecisionReview $review): bool
    {
        $record = $review->record;

        if ($record === null) {
            return false;
        }

        return $this->consent->mayWrite(
            $actor,
            $record->patient_id,
            $record->workspace_id,
            $record->record_kind,
            $record->id,
        );
    }
}
