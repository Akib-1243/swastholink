<?php

declare(strict_types=1);

namespace App\Modules\Privacy\DataRetention\Policies;

use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;

/**
 * Who may read and record processing activities (gap G-06).
 *
 * A record belongs to a workspace, or to the platform when it belongs to no workspace. Managers of a workspace
 * record and read its activities; a platform administrator reads and records platform-wide ones.
 */
final class ProcessingRecordPolicy
{
    public function __construct(private CapabilityResolver $capabilities) {}

    /** The actor may record a processing activity for this workspace (null = platform). */
    public function manage(User $actor, ?string $workspaceId): bool
    {
        if ($workspaceId === null) {
            return $this->capabilities->hasPlatformCapability($actor, 'catalog.manage');
        }

        return $this->capabilities->hasWorkspaceCapability($actor, $workspaceId, 'workspace.manage');
    }

    /**
     * The workspaces whose processing records the actor may read.
     *
     * @return list<string>
     */
    public function readableWorkspaceIds(User $actor): array
    {
        return $this->capabilities->workspaceIdsWith($actor, 'workspace.manage');
    }

    /** The actor may read the processing records that belong to no workspace. */
    public function readsPlatform(User $actor): bool
    {
        return $this->capabilities->hasPlatformCapability($actor, 'catalog.manage');
    }
}
