<?php

declare(strict_types=1);

namespace App\Modules\Platform\MasterData\Policies;

use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;

/** Platform administrators who maintain the shared lists. */
final class MasterDataEntryPolicy
{
    public function __construct(private CapabilityResolver $capabilities) {}

    public function view(User $actor): bool
    {
        return $this->capabilities->hasPlatformCapability($actor, 'catalog.manage');
    }
}
