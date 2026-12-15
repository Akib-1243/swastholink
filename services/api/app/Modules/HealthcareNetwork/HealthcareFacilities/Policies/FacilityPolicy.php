<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\HealthcareFacilities\Policies;

use App\Modules\HealthcareNetwork\HealthcareOrganizations\Models\HealthcareOrganization;
use App\Modules\HealthcareNetwork\HealthcareOrganizations\Policies\ProviderProfilePolicy;
use App\Modules\Platform\Identity\Models\User;

/** Facilities follow their organization: its owners maintain them. */
final class FacilityPolicy
{
    public function __construct(private ProviderProfilePolicy $organizations) {}

    public function manage(User $actor, HealthcareOrganization $organization): bool
    {
        return $this->organizations->update($actor, $organization);
    }
}
