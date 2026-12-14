<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authentication\Actions;

use App\Modules\Platform\Authentication\Events\SessionRevoked;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Revoke every session except the one making the request.
 *
 * The session epoch is bumped as well, so a session row that is not tracked by
 * the database driver still fails the epoch check on its next request.
 */
final class RevokeAllSessions
{
    /**
     * @return int The number of revoked session rows.
     */
    public function handle(User $user, ?string $currentSessionId = null): int
    {
        $changed = User::query()->whereKey($user->id)->where('status', 'active')
            ->where('session_epoch', $user->session_epoch)->increment('session_epoch');
        abort_unless($changed === 1, 409);
        $user->refresh();

        $revoked = 0;

        if (config('session.driver') === 'database') {
            $query = DB::table((string) config('session.table', 'sessions'))
                ->where('user_id', $user->id);

            if (is_string($currentSessionId) && $currentSessionId !== '') {
                $query->where('id', '!=', $currentSessionId);
            }

            $revoked = $query->delete();
        }

        SessionRevoked::dispatch($user, null);

        return $revoked;
    }
}
