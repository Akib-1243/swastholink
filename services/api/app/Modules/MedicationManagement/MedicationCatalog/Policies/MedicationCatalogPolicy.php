<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\MedicationCatalog\Policies;

use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;

final class MedicationCatalogPolicy
{
    public function __construct(private CapabilityResolver $capabilities) {}

    public function manage(User $actor): bool
    {
        return $this->capabilities->hasPlatformCapability($actor, 'catalog.manage');
    }
}
