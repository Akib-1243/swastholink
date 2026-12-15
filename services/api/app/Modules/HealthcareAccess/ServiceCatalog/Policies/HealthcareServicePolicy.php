<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\ServiceCatalog\Policies;

use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;

/** Everyone reads active services; platform administrators maintain the list. */
final class HealthcareServicePolicy
{
    public function __construct(private CapabilityResolver $capabilities) {}

    public function manage(User $actor): bool
    {
        return $this->capabilities->hasPlatformCapability($actor, 'catalog.manage');
    }
}
