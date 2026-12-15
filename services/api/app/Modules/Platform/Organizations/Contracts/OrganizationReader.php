<?php

declare(strict_types=1);

namespace App\Modules\Platform\Organizations\Contracts;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Organizations\Models\Organization;
use App\Modules\Platform\Workspaces\Models\Workspace;

/**
 * How other modules look up an organization the person may act in. Each answer
 * is limited to the person's own usable memberships.
 */
interface OrganizationReader
{
    public function workspaceFor(User $user, string $workspaceId): ?Workspace;

    public function organizationFor(User $user, string $workspaceId): ?Organization;

    /**
     * @return list<Organization>
     */
    public function organizationsFor(User $user): array;
}
