<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CarePrograms\Policies;

use App\Modules\HealthcareNetwork\Professionals\Services\ProviderAccess;
use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;

final class CareProgramPolicy
{
    public function __construct(private CapabilityResolver $capabilities, private ProviderAccess $providers) {}

    public function manage(User $actor, string $workspaceId): bool
    {
        return $this->capabilities->hasWorkspaceCapability($actor, $workspaceId, 'workspace.manage');
    }

    /**
     * The workspaces whose programs the user may see: where they give care, and where they manage.
     *
     * @return list<string>
     */
    public function readableWorkspaces(User $user): array
    {
        return array_values(array_unique([...$this->providers->workspaceIds($user), ...$this->capabilities->workspaceIdsWith($user, 'workspace.manage')]));
    }
}
