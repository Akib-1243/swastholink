<?php

declare(strict_types=1);

namespace App\Modules\Clinical\ClinicalDecisionSupport\Queries;

use App\Modules\Clinical\ClinicalDecisionSupport\Models\ClinicalDecisionReview;
use App\Modules\HealthcareNetwork\Professionals\Services\ProviderAccess;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Database\Eloquent\Builder;

/**
 * Only verified clinicians in the record's workspace may see a clinical decision review.
 */
final class ClinicalDecisionReviewQuery
{
    public function __construct(private ProviderAccess $providers) {}

    /**
     * @return Builder<ClinicalDecisionReview>
     */
    public function visibleTo(User $actor): Builder
    {
        $workspaceIds = $this->providers->workspaceIds($actor);

        if ($workspaceIds === []) {
            return ClinicalDecisionReview::query()->whereRaw('1 = 0');
        }

        return ClinicalDecisionReview::query()
            ->with('record')
            ->whereHas('record', fn (Builder $query): Builder => $query->whereIn('workspace_id', $workspaceIds));
    }
}
