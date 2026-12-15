<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authentication\Actions;

use App\Modules\Platform\Authentication\Enums\DeviceTrustStatus;
use App\Modules\Platform\Authentication\Events\DeviceRegistered;
use App\Modules\Platform\Authentication\Events\SuspiciousLoginDetected;
use App\Modules\Platform\Authentication\Models\Device;
use App\Modules\Platform\Authentication\Services\DeviceService;
use App\Modules\Platform\Authentication\Services\DeviceTrustService;
use App\Modules\Platform\Identity\Models\User;

/**
 * Remember the device of a successful sign-in and announce new or removed ones.
 */
final class RegisterDevice
{
    public function __construct(
        private readonly DeviceService $devices,
        private readonly DeviceTrustService $trust,
    ) {}

    public function handle(User $user, string $userAgent): Device
    {
        $label = $this->devices->deviceLabel($userAgent);
        $removed = $this->trust->statusFor($user, $userAgent) === DeviceTrustStatus::Revoked;
        $device = Device::query()->firstOrNew(['user_id' => $user->id, 'label' => $label]);
        $new = ! $device->exists;
        // A removed device starts again from zero trust.
        $device->fill(['sign_in_count' => $new || $removed ? 1 : $device->sign_in_count + 1, 'last_seen_at' => now(), 'revoked_at' => null])->save();

        if ($new) {
            DeviceRegistered::dispatch($user, $label);
        } elseif ($removed) {
            SuspiciousLoginDetected::dispatch($user, null, null, 'revoked_device');
        }

        return $device;
    }
}
