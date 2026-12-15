<?php

declare(strict_types=1);

namespace App\Modules\Platform\Organizations\Policies;

use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Memberships\Services\OrganizationMembershipService;
use App\Modules\Platform\Organizations\Models\Organization;

final class OrganizationPolicy
{
    public function __construct(
        private readonly OrganizationMembershipService $memberships,
        private readonly CapabilityResolver $capabilities,
    ) {}

    /**
     * Read access: any active member of one of the organisation's workspaces.
     */
    public function view(User $user, Organization $organization): bool
    {
        return $this->memberships->memberOfOrganization($user, $organization->id);
    }

    public function update(User $user, Organization $organization): bool
    {
        return $this->memberships->ownsOrganization($user, $organization->id);
    }

    /**
     * Platform administration: list, suspend and restore any organisation.
     * It does not give access to the organisation's own data.
     */
    public function administer(User $user): bool
    {
        return $this->capabilities->hasPlatformCapability($user, 'organization.lifecycle');
    }
}
