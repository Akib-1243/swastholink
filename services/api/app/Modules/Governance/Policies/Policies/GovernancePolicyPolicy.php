<?php

declare(strict_types=1);

namespace App\Modules\Governance\Policies\Policies;

use App\Modules\Governance\Policies\Models\GovernancePolicy;
use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;

/**
 * Who may change a governance policy.
 *
 * A policy that belongs to a workspace is the workspace's own business, so its
 * managers write it and its managers approve it. A policy that belongs to no
 * workspace is a platform policy, so only a platform administrator approves it.
 */
final class GovernancePolicyPolicy
{
    public function __construct(
        private CapabilityResolver $capabilities,
    ) {}

    /** The actor may write a policy for this workspace. */
    public function write(User $actor, ?string $workspaceId): bool
    {
        if ($workspaceId === null) {
            return $this->capabilities->hasPlatformCapability($actor, 'catalog.manage');
        }

        return $this->capabilities->hasWorkspaceCapability($actor, $workspaceId, 'workspace.manage');
    }

    /** The actor may approve a policy. */
    public function approve(User $actor, GovernancePolicy $policy): bool
    {
        if ($policy->workspace_id === null) {
            return $this->capabilities->hasPlatformCapability($actor, 'catalog.manage');
        }

        return $this->capabilities->hasWorkspaceCapability($actor, $policy->workspace_id, 'workspace.manage');
    }

    /** The actor may retire a policy. */
    public function retire(User $actor, GovernancePolicy $policy): bool
    {
        return $this->approve($actor, $policy);
    }

    /** The actor may read the policies that belong to no workspace. */
    public function readsPlatformPolicies(User $actor): bool
    {
        return $this->capabilities->hasPlatformCapability($actor, 'catalog.manage');
    }

    /**
     * The workspaces whose policies the actor may read.
     *
     * @return list<string>
     */
    public function readableWorkspaceIds(User $actor): array
    {
        return $this->capabilities->workspaceIdsWith($actor, 'workspace.manage');
    }
}
