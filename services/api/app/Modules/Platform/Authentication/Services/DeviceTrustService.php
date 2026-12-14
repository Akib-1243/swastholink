<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authentication\Services;

use App\Modules\Platform\Authentication\Enums\DeviceTrustStatus;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Decides whether a device is trusted for an account.
 *
 * A device is trusted when the account has signed in from it before. Trust is
 * derived from the recorded sessions rather than a separate device table, so a
 * device that has been signed out of cannot remain trusted.
 */
final class DeviceTrustService
{
    /**
     * The number of distinct prior sessions that make a device trusted.
     */
    private const TRUST_THRESHOLD = 1;

    public function statusFor(User $user, string $userAgent): DeviceTrustStatus
    {
        if ($userAgent === '') {
            return DeviceTrustStatus::Untrusted;
        }

        if (config('session.driver') !== 'database') {
            return DeviceTrustStatus::Untrusted;
        }

        $priorSessions = DB::table((string) config('session.table', 'sessions'))
            ->where('user_id', $user->id)
            ->where('user_agent', $userAgent)
            ->count();

        return $priorSessions >= self::TRUST_THRESHOLD
            ? DeviceTrustStatus::Trusted
            : DeviceTrustStatus::Untrusted;
    }

    public function isTrusted(User $user, string $userAgent): bool
    {
        return $this->statusFor($user, $userAgent)->isTrusted();
    }
}
