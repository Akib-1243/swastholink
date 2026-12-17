<?php

declare(strict_types=1);

namespace App\Modules\Governance\IncidentManagement\Policies;

use App\Modules\Governance\IncidentManagement\Models\Incident;
use App\Modules\HealthcareNetwork\Professionals\Services\ProviderAccess;
use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;

/**
 * Who may change an incident.
 *
 * An incident belongs to a workspace, or to the platform when it belongs to no
 * workspace. Anyone who works in that workspace may report one. The managers of
 * that workspace contain it and close it.
 */
final class IncidentPolicy
{
    public function __construct(
        private ProviderAccess $providers,
        private CapabilityResolver $capabilities,
    ) {}

    /** The actor may report an incident for this workspace. */
    public function report(User $actor, ?string $workspaceId): bool
    {
        if ($workspaceId === null) {
            return $this->capabilities->hasPlatformCapability($actor, 'catalog.manage');
        }

        return in_array($workspaceId, $this->providers->workspaceIds($actor), true)
            || $this->capabilities->hasWorkspaceCapability($actor, $workspaceId, 'workspace.read')
            || $this->capabilities->hasWorkspaceCapability($actor, $workspaceId, 'workspace.manage');
    }

    /** The actor may contain and close this incident. */
    public function manage(User $actor, Incident $incident): bool
    {
        if ($incident->workspace_id === null) {
            return $this->capabilities->hasPlatformCapability($actor, 'catalog.manage');
        }

        return $this->capabilities->hasWorkspaceCapability($actor, $incident->workspace_id, 'workspace.manage');
    }

    /**
     * The workspaces whose incidents the actor may read.
     *
     * @return list<string>
     */
    public function readableWorkspaceIds(User $actor): array
    {
        $clinicians = $this->providers->professional($actor) === null ? [] : $this->providers->workspaceIds($actor);

        return array_values(array_unique([...$clinicians, ...$this->capabilities->workspaceIdsWith($actor, 'workspace.manage')]));
    }

    /** The actor may read the incidents that belong to no workspace. */
    public function readsPlatformIncidents(User $actor): bool
    {
        return $this->capabilities->hasPlatformCapability($actor, 'catalog.manage');
    }
}
