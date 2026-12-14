<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authorization\Services;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Memberships\Models\Membership;

/** Call inside the exclusive authority transaction before removing eligibility. */
final class ContinuityGuard
{
    public function administrator(User $target): void
    {
        $admins = User::query()->where('status', 'active')->whereNotNull('email_verified_at')
            ->whereHas('roles', fn ($roles) => $roles->where('scope', 'platform')->where('code', 'platform_admin'));
        if ((clone $admins)->whereKey($target->id)->exists()) {
            abort_unless($admins->whereKeyNot($target->id)->exists(), 409, 'A verified administrator must remain.');
        }
    }

    public function account(User $target): void
    {
        $this->administrator($target);
        foreach ($target->memberships()->where('status', 'active')->whereHas('workspace', fn ($q) => $q->whereNotNull('organization_id'))
            ->whereHas('roles', fn ($q) => $q->where('code', 'workspace_owner'))->get() as $membership) {
            $this->owner($membership);
        }
    }

    public function owner(Membership $member): void
    {
        if ($member->status !== 'active' || ! $member->roles()->where('code', 'workspace_owner')->exists()) {
            return;
        }
        $other = Membership::query()->where('workspace_id', $member->workspace_id)->whereKeyNot($member->id)
            ->where('status', 'active')->whereHas('user', fn ($q) => $q->where('status', 'active')->whereNotNull('email_verified_at'))
            ->whereHas('roles', fn ($q) => $q->where('scope', 'workspace')->where('code', 'workspace_owner'))->exists();
        abort_unless($other, 409, 'A verified workspace owner must remain.');
    }
}
