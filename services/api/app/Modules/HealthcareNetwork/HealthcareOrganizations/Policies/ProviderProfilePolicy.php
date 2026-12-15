<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\HealthcareOrganizations\Policies;

use App\Modules\HealthcareNetwork\HealthcareOrganizations\Models\HealthcareOrganization;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Memberships\Services\OrganizationMembershipService;

/** Who may create or change the healthcare profile of an organization: its owners. */
final class ProviderProfilePolicy
{
    public function __construct(private OrganizationMembershipService $memberships) {}

    public function create(User $actor, string $organizationId): bool
    {
        return $this->memberships->ownsOrganization($actor, $organizationId);
    }

    public function update(User $actor, HealthcareOrganization $profile): bool
    {
        return $this->memberships->ownsOrganization($actor, $profile->organization_id);
    }
}
