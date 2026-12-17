<?php

declare(strict_types=1);

namespace App\Modules\Platform\Locations\Policies;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Memberships\Services\OrganizationMembershipService;

/**
 * Who may change a location.
 *
 * A location belongs to an organization, so a write needs the organization
 * capability of the organization that owns it. Reading uses the workspace
 * scope instead, because a location may belong to an organization the reader
 * has no workspace of.
 */
final class LocationPolicy
{
    public function __construct(private OrganizationMembershipService $memberships) {}

    /** The caller may change locations of this organization. */
    public function update(User $actor, string $organizationId): bool
    {
        return $this->memberships->ownsOrganization($actor, $organizationId);
    }
}
