<?php

declare(strict_types=1);

namespace App\Modules\Platform\Audit\Policies;

use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;

final class AuditLogPolicy
{
    public function __construct(private CapabilityResolver $capabilities) {}

    /** Platform auditors read every event. */
    public function viewAll(User $actor): bool
    {
        return $this->capabilities->hasPlatformCapability($actor, 'audit.read.scoped');
    }

    /** Workspace owners read the business events of their own workspace. */
    public function viewWorkspace(User $actor, string $workspaceId): bool
    {
        return $this->capabilities->hasWorkspaceCapability($actor, $workspaceId, 'audit.read.workspace');
    }
}
