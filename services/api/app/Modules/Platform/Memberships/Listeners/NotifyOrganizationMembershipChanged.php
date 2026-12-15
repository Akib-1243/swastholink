<?php

declare(strict_types=1);

namespace App\Modules\Platform\Memberships\Listeners;

use App\Modules\Platform\Identity\Notifications\SecurityAlertNotification;
use App\Modules\Platform\Memberships\Events\OrganizationMemberAdded;
use App\Modules\Platform\Memberships\Events\OrganizationMemberRemoved;
use App\Modules\Platform\Memberships\Events\OrganizationMembershipSuspended;

/** Tells members about changes that someone else made to their membership. */
final class NotifyOrganizationMembershipChanged
{
    public function handle(OrganizationMemberAdded|OrganizationMemberRemoved|OrganizationMembershipSuspended $event): void
    {
        $member = $event->membership->user;
        if ($member === null || $member->id === $event->actorId) {
            return;
        }
        $workspace = $event->membership->workspace->name ?? 'a workspace';
        $message = match (true) {
            $event instanceof OrganizationMemberAdded => "You were added to {$workspace}.",
            $event instanceof OrganizationMembershipSuspended => "Your access to {$workspace} was suspended.",
            default => "Your access to {$workspace} was removed.",
        };
        (new SecurityAlertNotification('Your SwasthoLink workspace access changed', $message))->deliverTo($member);
    }
}
