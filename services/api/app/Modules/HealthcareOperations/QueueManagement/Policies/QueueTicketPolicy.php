<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\QueueManagement\Policies;

use App\Modules\HealthcareOperations\QueueManagement\Models\QueueTicket;
use App\Shared\Clinical\WorkspaceClinicalAccess;
use App\Modules\Platform\Identity\Models\User;

/**
 * Who may work a queue ticket.
 *
 * A ticket belongs to a workspace, so the people who work in that workspace
 * work its queue.
 */
final class QueueTicketPolicy
{
    public function __construct(private WorkspaceClinicalAccess $access) {}

    /** The actor may read this ticket. */
    public function view(User $actor, QueueTicket $ticket): bool
    {
        return $this->access->readsIn($actor, $ticket->workspace_id);
    }

    /** The actor may call, start, complete, skip or cancel this ticket. */
    public function work(User $actor, QueueTicket $ticket): bool
    {
        return $this->access->actsIn($actor, $ticket->workspace_id);
    }

    /**
     * The workspaces whose tickets the actor may read.
     *
     * @return list<string>
     */
    public function readableWorkspaceIds(User $actor): array
    {
        return $this->access->readableWorkspaceIds($actor);
    }
}
