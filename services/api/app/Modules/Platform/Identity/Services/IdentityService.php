<?php

declare(strict_types=1);

namespace App\Modules\Platform\Identity\Services;

use App\Modules\Platform\Identity\Contracts\IdentityReader;
use App\Modules\Platform\Identity\Enums\IdentityType;
use App\Modules\Platform\Identity\Models\User;

final class IdentityService implements IdentityReader
{
    public function isPatient(User $user): bool
    {
        return $user->patient !== null;
    }

    public function isProfessional(User $user): bool
    {
        return $user->professional !== null;
    }

    public function isOrganizationMember(User $user): bool
    {
        return $user->memberships()
            ->eligible()
            ->whereHas('workspace', fn ($query) => $query->whereNotNull('organization_id'))
            ->exists();
    }

    /**
     * @return list<string>
     */
    public function participationKinds(User $user): array
    {
        $user->load(['patient', 'professional', 'memberships' => fn ($q) => $q->eligible()->with('workspace')]);

        $kinds = [];

        if ($user->patient !== null) {
            $kinds[] = IdentityType::Patient->participationKind();
        }

        if ($user->professional !== null) {
            $kinds[] = IdentityType::Professional->participationKind();
        }

        foreach ($user->memberships as $membership) {
            if ($membership->status !== 'active') {
                continue;
            }

            if ($membership->workspace !== null && $membership->workspace->organization_id !== null) {
                $kinds[] = IdentityType::Organization->participationKind();
            }
        }

        return array_values(array_unique($kinds));
    }
}
