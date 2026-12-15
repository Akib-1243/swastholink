<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authentication\Services;

use App\Modules\Platform\Authentication\Enums\DeviceTrustStatus;
use App\Modules\Platform\Authentication\Models\Device;
use App\Modules\Platform\Identity\Models\User;

/**
 * Decides whether a device is trusted for an account.
 *
 * A device is trusted once the account has signed in from it more than once and
 * has not removed it. Trust never replaces the password.
 */
final class DeviceTrustService
{
    public function __construct(private readonly DeviceService $devices) {}

    public function statusFor(User $user, string $userAgent): DeviceTrustStatus
    {
        return Device::query()->where('user_id', $user->id)->where('label', $this->devices->deviceLabel($userAgent))
            ->first()?->trustStatus() ?? DeviceTrustStatus::Untrusted;
    }

    public function isTrusted(User $user, string $userAgent): bool
    {
        return $this->statusFor($user, $userAgent)->isTrusted();
    }
}
