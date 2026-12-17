<?php

declare(strict_types=1);

namespace App\Shared\Clinical;

use App\Modules\HealthcareNetwork\Professionals\Services\ProviderAccess;
use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;

/**
 * Who may act on the clinical records of a workspace.
 *
 * The work of a hospital is done by the people who work in it, so a verified
 * professional of the workspace may act on its records. A manager of the
 * workspace may act on them too, because they are answerable for what the
 * workspace does.
 *
 * Every HealthcareOperations module answers through this service, so the rule
 * is the same in all of them.
 */
final class WorkspaceClinicalAccess
{
    public function __construct(
        private CapabilityResolver $capabilities,
        private ProviderAccess $providers,
    ) {}

    /** The actor may act on the records of this workspace. */
    public function actsIn(User $actor, ?string $workspaceId): bool
    {
        if ($workspaceId === null) {
            return $this->readsPlatformRecords($actor);
        }

        if (in_array($workspaceId, $this->providers->workspaceIds($actor), true)) {
            return true;
        }

        return $this->capabilities->hasWorkspaceCapability($actor, $workspaceId, 'workspace.manage');
    }

    /** The actor may read the records of this workspace. */
    public function readsIn(User $actor, ?string $workspaceId): bool
    {
        if ($workspaceId === null) {
            return $this->readsPlatformRecords($actor);
        }

        if (in_array($workspaceId, $this->providers->workspaceIds($actor), true)) {
            return true;
        }

        return $this->capabilities->hasWorkspaceCapability($actor, $workspaceId, 'workspace.read')
            || $this->capabilities->hasWorkspaceCapability($actor, $workspaceId, 'workspace.manage');
    }

    /**
     * The workspaces whose records the actor may read.
     *
     * @return list<string>
     */
    public function readableWorkspaceIds(User $actor): array
    {
        $ids = $this->capabilities->workspaceIdsWith($actor, 'workspace.read');
        foreach ($this->capabilities->workspaceIdsWith($actor, 'workspace.manage') as $id) {
            $ids[] = $id;
        }
        foreach ($this->providers->workspaceIds($actor) as $id) {
            $ids[] = $id;
        }

        return array_values(array_unique($ids));
    }

    /** The actor may read the records that belong to no workspace. */
    public function readsPlatformRecords(User $actor): bool
    {
        return $this->capabilities->hasPlatformCapability($actor, 'catalog.manage');
    }
}
