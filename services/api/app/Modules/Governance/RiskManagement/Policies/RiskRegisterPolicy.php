<?php

declare(strict_types=1);

namespace App\Modules\Governance\RiskManagement\Policies;

use App\Modules\Governance\RiskManagement\Models\RiskRegister;
use App\Modules\HealthcareNetwork\Professionals\Services\ProviderAccess;
use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;

/**
 * Who may change a risk on the register.
 *
 * A risk belongs to a workspace, or to the platform when it belongs to no
 * workspace. The managers of that workspace decide what is done about it.
 */
final class RiskRegisterPolicy
{
    public function __construct(
        private ProviderAccess $providers,
        private CapabilityResolver $capabilities,
    ) {}

    /** The actor may register a risk for this workspace. */
    public function register(User $actor, ?string $workspaceId): bool
    {
        if ($workspaceId === null) {
            return $this->capabilities->hasPlatformCapability($actor, 'catalog.manage');
        }

        return $this->capabilities->hasWorkspaceCapability($actor, $workspaceId, 'workspace.manage');
    }

    /** The actor may accept, reduce and close this risk. */
    public function manage(User $actor, RiskRegister $risk): bool
    {
        return $this->register($actor, $risk->workspace_id);
    }

    /**
     * The workspaces whose risks the actor may read.
     *
     * @return list<string>
     */
    public function readableWorkspaceIds(User $actor): array
    {
        return $this->capabilities->workspaceIdsWith($actor, 'workspace.manage');
    }

    /** The actor may read the risks that belong to no workspace. */
    public function readsPlatformRisks(User $actor): bool
    {
        return $this->capabilities->hasPlatformCapability($actor, 'catalog.manage');
    }
}
