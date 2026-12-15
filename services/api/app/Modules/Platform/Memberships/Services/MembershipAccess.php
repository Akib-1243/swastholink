<?php

declare(strict_types=1);

namespace App\Modules\Platform\Memberships\Services;

use App\Modules\Platform\Authorization\Services\ContextualAccessService;
use App\Modules\Platform\Authorization\Services\ContinuityGuard;
use App\Modules\Platform\Memberships\Models\Membership;

/** Shared by suspending, removing and leaving, so none of them can skip a step. */
final class MembershipAccess
{
    public function __construct(private ContinuityGuard $guard, private ContextualAccessService $contextual) {}

    public function withdraw(Membership $member, string $status): void
    {
        $this->guard->owner($member);
        $member->roles()->detach();
        InvitationService::cancel($member->workspace_id, $member->user_id);
        $this->contextual->withdraw($member->user_id, $member->workspace_id, request()->user()?->id);
        InvitationService::cancelRecipient($member->workspace_id, $member->user->email);
        $member->status = $status;
        $member->save();
    }
}
