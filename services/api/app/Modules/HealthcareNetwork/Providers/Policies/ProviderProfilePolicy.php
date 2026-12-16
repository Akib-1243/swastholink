<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Providers\Policies;

use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;

/** The workspace writes its profile; platform administrators can take it off the directory. */
final class ProviderProfilePolicy
{
    public function __construct(private CapabilityResolver $capabilities) {}

    public function manage(User $actor, string $workspaceId): bool
    {
        return $this->capabilities->hasWorkspaceCapability($actor, $workspaceId, 'workspace.manage');
    }

    public function suspend(User $actor): bool
    {
        return $this->capabilities->hasPlatformCapability($actor, 'organization.lifecycle');
    }
}
