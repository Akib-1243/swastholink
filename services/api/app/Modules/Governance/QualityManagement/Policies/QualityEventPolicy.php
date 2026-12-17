<?php

declare(strict_types=1);

namespace App\Modules\Governance\QualityManagement\Policies;

use App\Modules\Governance\QualityManagement\Models\CorrectiveAction;
use App\Modules\Governance\QualityManagement\Models\QualityEvent;
use App\Modules\HealthcareNetwork\Professionals\Services\ProviderAccess;
use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;

/**
 * Who may change a quality event and the work it causes.
 *
 * A quality event belongs to a workspace. Anyone in that workspace may report
 * one; the managers of that workspace review it, close it, and decide who does
 * the work.
 */
final class QualityEventPolicy
{
    public function __construct(
        private ProviderAccess $providers,
        private CapabilityResolver $capabilities,
    ) {}

    /** The actor may report a quality event for this workspace. */
    public function report(User $actor, string $workspaceId): bool
    {
        return in_array($workspaceId, $this->providers->workspaceIds($actor), true)
            || $this->capabilities->hasWorkspaceCapability($actor, $workspaceId, 'workspace.read');
    }

    /** The actor may review, close and act on this event. */
    public function manage(User $actor, string $workspaceId): bool
    {
        return $this->capabilities->hasWorkspaceCapability($actor, $workspaceId, 'workspace.manage');
    }

    /**
     * The workspaces whose quality events the actor may read.
     *
     * @return list<string>
     */
    public function readableWorkspaceIds(User $actor): array
    {
        $clinicians = $this->providers->professional($actor) === null ? [] : $this->providers->workspaceIds($actor);

        return array_values(array_unique([...$clinicians, ...$this->capabilities->workspaceIdsWith($actor, 'workspace.manage')]));
    }
}
