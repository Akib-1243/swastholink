<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authentication\Services;

use App\Modules\Platform\Authentication\Models\MfaMethod;
use App\Modules\Platform\Authentication\Models\MfaRecoveryCode;
use App\Modules\Platform\Identity\Models\User;

/**
 * Two-factor authentication with an authenticator app (gap G-22): enrolment, confirmation, use and disable.
 *
 * A TOTP code or a recovery code stands in for the second factor. A recovery code works once; a TOTP code is
 * refused once its 30-second step has been used, so a seen code cannot be replayed inside its window.
 */
final class MfaService
{
    /** How long a sign-in waits for its verification code. */
    public const int CHALLENGE_MINUTES = 10;

    /** Wrong codes allowed in one challenge before it is ended. */
    public const int MAX_ATTEMPTS = 5;

    public const int RECOVERY_CODE_COUNT = 8;

    private const string RECOVERY_ALPHABET = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

    public function __construct(private readonly TotpService $totp) {}

    public function confirmed(User $user): ?MfaMethod
    {
        return MfaMethod::query()->where('user_id', $user->id)->where('method_type', MfaMethod::TOTP)
            ->whereNotNull('confirmed_at')->whereNull('disabled_at')->orderByDesc('confirmed_at')->first();
    }

    public function hasConfirmedMethod(User $user): bool
    {
        return $this->confirmed($user) !== null;
    }

    public function pending(User $user): ?MfaMethod
    {
        return MfaMethod::query()->where('user_id', $user->id)->where('method_type', MfaMethod::TOTP)
            ->whereNull('confirmed_at')->whereNull('disabled_at')->orderByDesc('created_at')->first();
    }

    /**
     * Starts (or restarts) an unconfirmed enrolment. The secret is shown once, here.
     *
     * @return array{0: MfaMethod, 1: string} the pending method and its secret
     */
    public function begin(User $user): array
    {
        abort_if($this->confirmed($user) !== null, 409, 'Two-factor authentication is already enabled.');
        MfaMethod::query()->where('user_id', $user->id)->whereNull('confirmed_at')->delete();
        $secret = $this->totp->generateSecret();
        $method = MfaMethod::query()->create([
            'user_id' => $user->id,
            'method_type' => MfaMethod::TOTP,
            'secret_encrypted' => $secret,
        ]);

        return [$method, $secret];
    }

    /** Confirms a pending enrolment with a code from the authenticator. */
    public function confirm(User $user, MfaMethod $method, string $code): bool
    {
        if ($method->user_id !== $user->id) {
            return false;
        }
        $step = $this->totp->verify($method->secret_encrypted, $code, $method->last_used_step);
        if ($step === null) {
            return false;
        }
        $method->forceFill(['confirmed_at' => now(), 'last_used_step' => $step])->save();

        return true;
    }

    /** Uses a TOTP code or a recovery code. A code that works is spent at once. */
    public function consume(User $user, string $code): bool
    {
        $code = trim($code);
        $method = $this->confirmed($user);
        if ($method === null) {
            return false;
        }
        if (preg_match('/^\d{6}$/D', $code) === 1) {
            $step = $this->totp->verify($method->secret_encrypted, $code, $method->last_used_step);
            if ($step === null) {
                return false;
            }
            $method->forceFill(['last_used_step' => $step])->save();

            return true;
        }

        $digest = hash('sha256', strtoupper($code));
        $row = MfaRecoveryCode::query()->where('user_id', $user->id)->where('code_digest', $digest)->whereNull('used_at')->first();
        if ($row === null) {
            return false;
        }
        $row->forceFill(['used_at' => now()])->save();

        return true;
    }

    /**
     * Replaces the user's recovery codes; the new ones are shown once, here.
     *
     * @return list<string>
     */
    public function issueRecoveryCodes(User $user): array
    {
        MfaRecoveryCode::query()->where('user_id', $user->id)->delete();
        $codes = [];
        for ($i = 0; $i < self::RECOVERY_CODE_COUNT; $i++) {
            $code = $this->newCode();
            $codes[] = $code;
            MfaRecoveryCode::query()->create(['user_id' => $user->id, 'code_digest' => hash('sha256', $code)]);
        }

        return $codes;
    }

    public function remainingRecoveryCodes(User $user): int
    {
        return MfaRecoveryCode::query()->where('user_id', $user->id)->whereNull('used_at')->count();
    }

    public function disable(User $user): void
    {
        MfaMethod::query()->where('user_id', $user->id)->whereNull('disabled_at')->update(['disabled_at' => now()]);
        MfaRecoveryCode::query()->where('user_id', $user->id)->delete();
    }

    private function newCode(): string
    {
        $code = '';
        $max = strlen(self::RECOVERY_ALPHABET) - 1;
        foreach (str_split(random_bytes(10)) as $byte) {
            $code .= self::RECOVERY_ALPHABET[ord($byte) % ($max + 1)];
        }

        return $code;
    }
}
