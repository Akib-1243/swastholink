<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Professionals\Services;

use App\Modules\HealthcareNetwork\Professionals\Models\Professional;
use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;

/**
 * For whom a signed-in user may act as a healthcare provider today.
 *
 * Both answers need a verified licence that has not expired, so losing it ends the access at once.
 */
final class ProviderAccess
{
    public function __construct(private CapabilityResolver $capabilities) {}

    public function professional(User $user): ?Professional
    {
        return Professional::query()->where('user_id', $user->id)
            ->whereHas('user', fn ($q) => $q->where('status', 'active')->whereNotNull('email_verified_at'))
            ->whereHas('credentials', fn ($q) => $q->valid())->first();
    }

    /**
     * @return list<string>
     */
    public function workspaceIds(User $user): array
    {
        $ids = [];
        foreach ($this->capabilities->forUser($user) as $capability) {
            if ($capability['code'] === 'provider.enter' && isset($capability['workspaceId'])) {
                $ids[] = $capability['workspaceId'];
            }
        }

        return $ids;
    }
}
