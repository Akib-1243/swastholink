<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authentication\Actions;

use App\Modules\Platform\Identity\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;

/**
 * Change a password for a signed-in account.
 *
 * Every other session is invalidated by bumping the session epoch and removing
 * the other session rows; the caller's own session is regenerated afterwards by
 * the controller so the browser keeps working.
 */
final class UpdateUserPassword
{
    /**
     * @return int The session epoch the account moved to.
     */
    public function handle(User $user, string $password, ?string $currentSessionId = null): int
    {
        $nextEpoch = ((int) $user->session_epoch) + 1;

        DB::transaction(function () use ($user, $password, $nextEpoch, $currentSessionId): void {
            $current = User::query()->lockForUpdate()->findOrFail($user->id);
            abort_if($current->status !== 'active' || $current->session_epoch !== $user->session_epoch, 409);
            $user->pending_email = $user->email_change_digest = $user->email_change_expires_at = null;
            Password::broker()->deleteToken($user);
            $user->update([
                'password' => Hash::make($password),
                'session_epoch' => $nextEpoch,
            ]);

            if (config('session.driver') === 'database') {
                $query = DB::table((string) config('session.table', 'sessions'))
                    ->where('user_id', $user->id);

                if (is_string($currentSessionId) && $currentSessionId !== '') {
                    $query->where('id', '!=', $currentSessionId);
                }

                $query->delete();
            }
        });

        return $nextEpoch;
    }
}
