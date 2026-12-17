<?php

declare(strict_types=1);

namespace App\Modules\Governance\ClinicalSafety\Policies;

use App\Modules\Governance\ClinicalSafety\Models\ClinicalSafetyCase;
use App\Modules\HealthcareNetwork\Professionals\Services\ProviderAccess;
use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;

final class ClinicalSafetyCasePolicy
{
    public function __construct(private ProviderAccess $providers, private CapabilityResolver $capabilities) {}

    /** A verified professional of the workspace. */
    public function write(User $actor, string $workspaceId): bool
    {
        return in_array($workspaceId, $this->providers->workspaceIds($actor), true) && $this->providers->professional($actor) !== null;
    }

    public function manage(User $actor, string $workspaceId): bool
    {
        return $this->capabilities->hasWorkspaceCapability($actor, $workspaceId, 'workspace.manage');
    }

    /** Nobody approves their own case. */
    public function approve(User $actor, ClinicalSafetyCase $case): bool
    {
        return $case->written_by !== $actor->id && $this->manage($actor, $case->workspace_id);
    }

    /**
     * Where the user reads every case.
     *
     * @return list<string>
     */
    public function readableWorkspaceIds(User $actor): array
    {
        $clinical = $this->providers->professional($actor) === null ? [] : $this->providers->workspaceIds($actor);

        return array_values(array_unique([...$clinical, ...$this->capabilities->workspaceIdsWith($actor, 'workspace.manage')]));
    }
}
