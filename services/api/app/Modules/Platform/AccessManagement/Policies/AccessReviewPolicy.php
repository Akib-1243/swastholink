<?php

declare(strict_types=1);

namespace App\Modules\Platform\AccessManagement\Policies;

use App\Modules\Platform\AccessManagement\Models\AccessReview;
use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Memberships\Models\Membership;

/** Membership managers review the members of their workspace, never themselves. */
final class AccessReviewPolicy
{
    public function __construct(private CapabilityResolver $capabilities) {}

    public function review(User $actor, Membership $membership): bool
    {
        return $membership->user_id !== $actor->id
            && $this->capabilities->hasWorkspaceCapability($actor, $membership->workspace_id, 'membership.manage');
    }

    /** Only the person who wrote a review may correct it. */
    public function correct(User $actor, AccessReview $review): bool
    {
        return $review->reviewer_id === $actor->id;
    }
}
