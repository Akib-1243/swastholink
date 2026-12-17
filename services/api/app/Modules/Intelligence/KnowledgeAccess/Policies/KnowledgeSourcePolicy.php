<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\KnowledgeAccess\Policies;

use App\Modules\Intelligence\KnowledgeAccess\Models\KnowledgeSource;
use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;

/**
 * Who may change a knowledge source.
 *
 * A source belongs to a workspace, or to the platform when it belongs to no
 * workspace. The managers of that workspace decide what the assistant may
 * rely on.
 */
final class KnowledgeSourcePolicy
{
    public function __construct(private CapabilityResolver $capabilities) {}

    /** The actor may write a source for this workspace. */
    public function write(User $actor, ?string $workspaceId): bool
    {
        if ($workspaceId === null) {
            return $this->capabilities->hasPlatformCapability($actor, 'catalog.manage');
        }

        return $this->capabilities->hasWorkspaceCapability($actor, $workspaceId, 'workspace.manage');
    }

    /** The actor may approve this source. */
    public function approve(User $actor, KnowledgeSource $source): bool
    {
        return $this->write($actor, $source->workspace_id);
    }

    /** The actor may retire this source. */
    public function retire(User $actor, KnowledgeSource $source): bool
    {
        return $this->approve($actor, $source);
    }

    /**
     * The workspaces whose sources the actor may read.
     *
     * @return list<string>
     */
    public function readableWorkspaceIds(User $actor): array
    {
        return $this->capabilities->workspaceIdsWith($actor, 'workspace.manage');
    }

    /** The actor may read the sources that belong to no workspace. */
    public function readsPlatformSources(User $actor): bool
    {
        return $this->capabilities->hasPlatformCapability($actor, 'catalog.manage');
    }
}
