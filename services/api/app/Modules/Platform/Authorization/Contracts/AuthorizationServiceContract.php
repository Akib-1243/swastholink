<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authorization\Contracts;

use App\Modules\Platform\Authorization\Enums\AccessScope;
use App\Modules\Platform\Identity\Models\User;

interface AuthorizationServiceContract
{
    /**
     * Determine whether a user holds a capability at the requested scope.
     *
     * A platform-scoped capability is implied by any workspace grant of the same code,
     * but a workspace-scoped grant never implies a platform-scoped one.
     */
    public function allows(User $user, string $capabilityCode, AccessScope $scope, ?string $workspaceId = null): bool;

    /**
     * Resolve every capability held by a user, optionally narrowed to one workspace.
     *
     * @return list<array{code: string, scope: string, workspaceId?: string}>
     */
    public function capabilitiesFor(User $user, ?string $workspaceId = null): array;
}
