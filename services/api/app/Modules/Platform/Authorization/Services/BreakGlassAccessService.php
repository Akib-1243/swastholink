<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authorization\Services;

use App\Modules\Platform\Authorization\Models\BreakGlassAccess;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Emergency access. Off unless EMERGENCY_ACCESS_ENABLED is set, because the
 * emergency policy is not approved and is outside the MVP.
 */
final class BreakGlassAccessService
{
    public function ensureEnabled(): void
    {
        abort_unless(config('authorization.emergency_access') === true, 404);
    }

    /**
     * Whether the person has an open emergency in the workspace. The domain that
     * owns the record must still check the patient and record the access.
     */
    public function isActive(User $user, string $workspaceId): bool
    {
        return config('authorization.emergency_access') === true
            && BreakGlassAccess::query()->active()->where('user_id', $user->id)->where('workspace_id', $workspaceId)->exists();
    }

    /**
     * @return LengthAwarePaginator<int, BreakGlassAccess>
     */
    public function paginate(string $workspaceId, int $perPage): LengthAwarePaginator
    {
        return BreakGlassAccess::query()->where('workspace_id', $workspaceId)->with('user')
            ->orderByDesc('created_at')->orderBy('id')->paginate($perPage);
    }
}
