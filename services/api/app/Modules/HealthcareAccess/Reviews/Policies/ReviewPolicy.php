<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Reviews\Policies;

use App\Modules\HealthcareAccess\Reviews\Models\Review;
use App\Modules\HealthcareAccess\Reviews\Models\ReviewReport;
use App\Modules\HealthcareNetwork\Professionals\Services\ProviderAccess;
use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;

/**
 * Who may moderate a review and decide a report about one.
 *
 * The author writes the review. A report about a review is decided by the
 * provider that gave the service, because they are the party the review names
 * and the party whose own workspace the decision belongs to.
 */
final class ReviewPolicy
{
    public function __construct(
        private CapabilityResolver $capabilities,
        private ProviderAccess $providers,
    ) {}

    /** The review was written by this account. */
    public function viewOwn(User $actor, Review $review): bool
    {
        return (int) $review->author_id === (int) $actor->id;
    }

    /**
     * The actor may decide a report about this review.
     *
     * The provider that gave the service decides, and so does the platform,
     * because a report about abuse is a platform matter.
     */
    public function decide(User $actor, Review $review): bool
    {
        return $this->serves($actor, $review) || $this->capabilities->hasPlatformCapability($actor, 'catalog.manage');
    }

    private function serves(User $actor, Review $review): bool
    {
        $workspaceId = $this->workspaceOf($review);
        if ($workspaceId === null) {
            return false;
        }

        if (in_array($workspaceId, $this->providers->workspaceIds($actor), true)) {
            return true;
        }

        return $this->capabilities->hasWorkspaceCapability($actor, $workspaceId, 'workspace.manage');
    }

    /** The workspace whose service the review is about. */
    private function workspaceOf(Review $review): ?string
    {
        if ($review->booking_id !== null) {
            return $review->booking?->workspace_id;
        }

        if ($review->appointment_id !== null) {
            return \Illuminate\Support\Facades\DB::table('appointments')
                ->where('id', $review->appointment_id)
                ->value('workspace_id');
        }

        return null;
    }
}
