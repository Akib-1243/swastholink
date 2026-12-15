<?php

declare(strict_types=1);

namespace App\Modules\Platform\Organizations\Policies;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Organizations\Models\Organization;

/** Departments follow their organization: members read, managers change. */
final class DepartmentPolicy
{
    public function __construct(private OrganizationPolicy $organizations) {}

    public function viewAny(User $actor, Organization $organization): bool
    {
        return $this->organizations->view($actor, $organization);
    }

    public function manage(User $actor, Organization $organization): bool
    {
        return $this->organizations->update($actor, $organization);
    }
}
