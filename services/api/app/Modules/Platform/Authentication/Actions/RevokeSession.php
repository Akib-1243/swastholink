<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authentication\Actions;

use App\Modules\Platform\Authentication\Events\SessionRevoked;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Revoke a single session by its opaque revocation handle.
 */
final class RevokeSession
{
    /**
     * @return bool True when a session row was removed.
     */
    public function handle(User $user, string $revocationHandle): bool
    {
        if (config('session.driver') !== 'database') {
            return false;
        }

        $deleted = DB::table((string) config('session.table', 'sessions'))
            ->where('user_id', $user->id)
            ->where('revocation_handle', $revocationHandle)
            ->delete();

        if ($deleted === 0) {
            return false;
        }

        SessionRevoked::dispatch($user, $revocationHandle);

        return true;
    }
}
