<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Support\Policies;

use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\SharedServices\Support\Models\SupportTicket;

final class SupportTicketPolicy
{
    public function __construct(private CapabilityResolver $capabilities) {}

    public function staff(User $actor): bool
    {
        return $this->capabilities->hasPlatformCapability($actor, 'support.manage');
    }

    /** Nobody is support staff for their own ticket. */
    public function handle(User $actor, SupportTicket $ticket): bool
    {
        return $ticket->requester_id !== $actor->id && $this->staff($actor);
    }

    public function inWorkspace(User $actor, string $workspaceId): bool
    {
        return in_array($workspaceId, $this->capabilities->workspaceIdsWith($actor, 'workspace.read'), true);
    }
}
