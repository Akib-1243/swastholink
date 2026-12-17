<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareTransitions\Policies;

use App\Modules\CareDelivery\CareTransitions\Models\CareTransition;
use App\Modules\HealthcareNetwork\Professionals\Services\ProviderAccess;
use App\Modules\Platform\Identity\Models\User;

final class CareTransitionPolicy
{
    public function __construct(private ProviderAccess $providers) {}

    /** Anyone with a provider role in the workspace that was asked. */
    public function answer(User $user, CareTransition $transition): bool
    {
        return in_array($transition->to_workspace_id, $this->providers->workspaceIds($user), true);
    }
}
