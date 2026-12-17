<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\InpatientManagement\Policies;

use App\Modules\HealthcareOperations\InpatientManagement\Models\InpatientStay;
use App\Shared\Clinical\WorkspaceClinicalAccess;
use App\Modules\Platform\Identity\Models\User;

/**
 * Who may change an inpatient stay.
 *
 * A stay belongs to a workspace, so the people who work in that workspace may
 * discharge or cancel it.
 */
final class InpatientStayPolicy
{
    public function __construct(private WorkspaceClinicalAccess $access) {}

    /** The actor may read this stay. */
    public function view(User $actor, InpatientStay $stay): bool
    {
        return $this->access->readsIn($actor, $stay->workspace_id);
    }

    /** The actor may discharge or cancel this stay. */
    public function discharge(User $actor, InpatientStay $stay): bool
    {
        return $this->access->actsIn($actor, $stay->workspace_id);
    }

    /**
     * The workspaces whose stays the actor may read.
     *
     * @return list<string>
     */
    public function readableWorkspaceIds(User $actor): array
    {
        return $this->access->readableWorkspaceIds($actor);
    }
}
