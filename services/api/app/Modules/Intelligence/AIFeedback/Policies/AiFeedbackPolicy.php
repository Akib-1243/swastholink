<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\AIFeedback\Policies;

use App\Modules\Intelligence\AIFeedback\Models\AiFeedback;
use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;

/** Who may read and record feedback about an AI output. */
final class AiFeedbackPolicy
{
    public function __construct(private CapabilityResolver $capabilities) {}

    /** The actor wrote the feedback, or manages AI governance. */
    public function view(User $actor, AiFeedback $feedback): bool
    {
        return $feedback->user_id === $actor->id || $this->readsAll($actor);
    }

    /** The actor has a verified email and may record feedback. */
    public function record(User $actor): bool
    {
        return $actor->hasVerifiedEmail();
    }

    /** The actor may read every person's feedback. */
    public function readsAll(User $actor): bool
    {
        return $this->capabilities->hasPlatformCapability($actor, 'ai.manage');
    }
}
