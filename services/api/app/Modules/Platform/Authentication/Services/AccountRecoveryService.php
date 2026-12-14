<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authentication\Services;

use App\Modules\Platform\Authentication\Enums\AccountRecoveryStatus;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Throwable;

/**
 * Orchestrates password recovery.
 *
 * Recovery responses are enumeration-safe: the caller cannot distinguish an
 * unknown address from an inactive account, and the same response is returned
 * in both cases.
 */
final class AccountRecoveryService
{
    /**
     * Issue a recovery token when the address maps to an active account.
     *
     * @return bool True when a token was actually issued.
     */
    public function requestRecovery(string $email): bool
    {
        $normalizedEmail = $this->normalize($email);
        $user = User::query()->whereRaw('LOWER(email) = ?', [$normalizedEmail])->lockForUpdate()->first();
        $credentials = ['email' => $user->email ?? $normalizedEmail, 'status' => 'active'];

        return Password::broker()->sendResetLink($credentials, static function (User $recipient, string $token): void {
            DB::afterCommit(static function () use ($recipient, $token): void {
                try {
                    $recipient->sendPasswordResetNotification($token);
                } catch (Throwable) {
                    Log::warning('recovery.delivery_failed');
                }
            });
        }) === Password::RESET_LINK_SENT;
    }

    /**
     * Consume a recovery token and rotate the password.
     *
     * Every persisted session for the account is invalidated by bumping the
     * session epoch, so a token reset also revokes previously issued sessions.
     */
    public function resetPassword(string $email, string $token, string $password): bool
    {
        $normalizedEmail = $this->normalize($email);

        return DB::transaction(function () use ($normalizedEmail, $token, $password): bool {
            $user = User::query()->whereRaw('LOWER(email) = ?', [$normalizedEmail])->lockForUpdate()->first();
            if (! $user instanceof User || $user->status !== 'active' || ! Password::broker()->tokenExists($user, $token)) {
                return false;
            }
            $user->pending_email = $user->email_change_digest = $user->email_change_expires_at = null;
            Password::broker()->deleteToken($user);
            $user->update([
                'password' => Hash::make($password),
                'session_epoch' => $user->session_epoch + 1,
            ]);

            if (config('session.driver') === 'database') {
                DB::table((string) config('session.table', 'sessions'))
                    ->where('user_id', $user->id)
                    ->delete();
            }

            return true;
        });
    }

    /**
     * The status a recovery attempt will report to the caller.
     */
    public function statusFor(bool $succeeded): AccountRecoveryStatus
    {
        return $succeeded ? AccountRecoveryStatus::Completed : AccountRecoveryStatus::Failed;
    }

    private function normalize(string $email): string
    {
        return Str::lower(trim($email));
    }
}
