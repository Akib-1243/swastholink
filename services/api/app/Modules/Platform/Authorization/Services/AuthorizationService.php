<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authorization\Services;

use App\Modules\Platform\Authorization\Contracts\AuthorizationServiceContract;
use App\Modules\Platform\Authorization\Enums\AccessScope;
use App\Modules\Platform\Identity\Models\User;

final class AuthorizationService implements AuthorizationServiceContract
{
    public function __construct(
        private readonly CapabilityResolver $capabilities,
    ) {}

    public function allows(User $user, string $capabilityCode, AccessScope $scope, ?string $workspaceId = null): bool
    {
        return match ($scope) {
            AccessScope::Platform => $this->capabilities->hasPlatformCapability($user, $capabilityCode),
            AccessScope::Workspace, AccessScope::Organization => $workspaceId !== null
                && $this->capabilities->hasWorkspaceCapability($user, $workspaceId, $capabilityCode),
        };
    }

    /**
     * @return list<array{code: string, scope: string, workspaceId?: string}>
     */
    public function capabilitiesFor(User $user, ?string $workspaceId = null): array
    {
        if ($workspaceId === null) {
            return $this->capabilities->forUser($user);
        }

        return $this->capabilities->forWorkspace($user, $workspaceId);
    }
}
