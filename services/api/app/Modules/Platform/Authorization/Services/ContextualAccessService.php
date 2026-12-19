<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authorization\Services;

use App\Modules\Platform\Authorization\Models\BreakGlassAccess;
use App\Modules\Platform\Authorization\Models\TemporaryAccessGrant;

/**
 * Access that depends on the moment rather than on a role.
 */
final class ContextualAccessService
{
    /**
     * Extra permissions an account holds right now, by workspace. The caller
     * must still check that the account is an eligible member there.
     *
     * @return array<string, list<string>>
     */
    public function activeFor(string $userId): array
    {
        $codes = [];
        foreach (TemporaryAccessGrant::query()->active()->where('user_id', $userId)->get() as $grant) {
            if (in_array($grant->capability_code, TemporaryAccessGrant::LENDABLE, true)) {
                $codes[$grant->workspace_id][] = $grant->capability_code;
            }
        }

        return $codes;
    }

    /**
     * End everything temporary that an account holds or gave to others, so
     * losing a role or membership cannot leave access behind.
     */
    public function withdraw(string $userId, ?string $workspaceId = null, ?string $endedBy = null): void
    {
        $end = ['ended_at' => now(), 'ended_by' => $endedBy];
        TemporaryAccessGrant::query()->active()->when($workspaceId, fn ($q) => $q->where('workspace_id', $workspaceId))
            ->where(fn ($q) => $q->where('user_id', $userId)->orWhere('granted_by', $userId))->update($end);
        BreakGlassAccess::query()->active()->when($workspaceId, fn ($q) => $q->where('workspace_id', $workspaceId))
            ->where('user_id', $userId)->update($end);
    }
}
