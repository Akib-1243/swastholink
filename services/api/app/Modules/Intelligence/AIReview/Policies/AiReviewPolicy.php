<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\AIReview\Policies;

use App\Modules\Intelligence\AIReview\Models\AiReview;
use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;

/** Who may read and record a review of an AI output. */
final class AiReviewPolicy
{
    public function __construct(private CapabilityResolver $capabilities) {}

    /** The actor reviewed the output, or manages AI governance. */
    public function view(User $actor, AiReview $review): bool
    {
        return $review->reviewer_id === $actor->id || $this->readsAll($actor);
    }

    /** The actor has a verified email and may record a review. */
    public function record(User $actor): bool
    {
        return $actor->hasVerifiedEmail();
    }

    /** The actor may read every review. */
    public function readsAll(User $actor): bool
    {
        return $this->capabilities->hasPlatformCapability($actor, 'ai.manage');
    }
}
