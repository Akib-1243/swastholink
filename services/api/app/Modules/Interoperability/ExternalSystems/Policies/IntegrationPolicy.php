<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\ExternalSystems\Policies;

use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;

/**
 * People who manage a workspace manage its connected systems and see how imports went.
 * This gives no access to the imported records: that still needs the patient's consent.
 */
final class IntegrationPolicy
{
    public function __construct(private CapabilityResolver $capabilities) {}

    public function manage(User $actor, string $workspaceId): bool
    {
        return in_array($workspaceId, $this->workspaceIds($actor), true);
    }

    /**
     * @return list<string>
     */
    public function workspaceIds(User $actor): array
    {
        $ids = [];
        foreach ($this->capabilities->forUser($actor) as $capability) {
            if ($capability['code'] === 'workspace.manage' && isset($capability['workspaceId'])) {
                $ids[] = $capability['workspaceId'];
            }
        }

        return $ids;
    }
}
