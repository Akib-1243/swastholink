<?php

declare(strict_types=1);

namespace App\Modules\Governance\Complaints\Policies;

use App\Modules\Governance\Complaints\Models\Complaint;
use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;

/**
 * Who may change a complaint.
 *
 * A complaint belongs to a workspace, or to the platform when it belongs to no
 * workspace. The managers of that workspace review it, answer it and close it.
 * The person who made the complaint may read it, so they can see what was
 * done.
 */
final class ComplaintPolicy
{
    public function __construct(private CapabilityResolver $capabilities) {}

    /** The actor may make a complaint against this workspace. */
    public function submit(User $actor, ?string $workspaceId): bool
    {
        if ($workspaceId === null) {
            return true;
        }

        return $this->capabilities->hasWorkspaceCapability($actor, $workspaceId, 'workspace.read')
            || $this->capabilities->hasWorkspaceCapability($actor, $workspaceId, 'workspace.manage');
    }

    /** The actor may review, answer and close this complaint. */
    public function manage(User $actor, Complaint $complaint): bool
    {
        if ($complaint->workspace_id === null) {
            return $this->capabilities->hasPlatformCapability($actor, 'catalog.manage');
        }

        return $this->capabilities->hasWorkspaceCapability($actor, $complaint->workspace_id, 'workspace.manage');
    }

    /**
     * The workspaces whose complaints the actor may read as a manager.
     *
     * @return list<string>
     */
    public function readableWorkspaceIds(User $actor): array
    {
        return $this->capabilities->workspaceIdsWith($actor, 'workspace.manage');
    }

    /** The actor may read the complaints that belong to no workspace. */
    public function readsPlatformComplaints(User $actor): bool
    {
        return $this->capabilities->hasPlatformCapability($actor, 'catalog.manage');
    }
}
