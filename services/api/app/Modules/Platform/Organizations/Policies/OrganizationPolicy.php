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

    public function view(User $user, Organization $organization): bool
    {
        return $this->memberships->ownsOrganization($user, $organization->id)
            || $this->capabilities->hasPlatformCapability($user, 'admin.enter');
    }

    public function update(User $user, Organization $organization): bool
    {
        return $this->memberships->ownsOrganization($user, $organization->id);
    }
}
