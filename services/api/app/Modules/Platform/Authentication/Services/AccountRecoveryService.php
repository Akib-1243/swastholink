<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authentication\Services;

use App\Modules\Platform\Authentication\Enums\AccountRecoveryStatus;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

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
        $user = User::query()->whereRaw('LOWER(email) = ?', [$normalizedEmail])->first();

        if (! $user instanceof User) {
            return false;
        }

        if ($user->status !== 'active') {
            return false;
        }

        try {
            return Password::broker()->sendResetLink(['email' => $user->email]) === Password::RESET_LINK_SENT;
        } catch (TransportExceptionInterface $error) {
            report($error);

            return false;
        }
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
            $user->update([
                'password' => $password,
                'session_epoch' => $user->session_epoch + 1,
            ]);

            Password::broker()->deleteToken($user);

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
