<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authentication\Listeners;

use App\Modules\Platform\Authentication\Events\DeviceRegistered;
use App\Modules\Platform\Authentication\Events\SuspiciousLoginDetected;
use App\Modules\Platform\Authentication\Models\Device;
use App\Modules\Platform\Authentication\Notifications\NewDeviceNotification;
use App\Modules\Platform\Identity\Notifications\SecurityAlertNotification;

final class NotifySuspiciousLogin
{
    public function handle(DeviceRegistered|SuspiciousLoginDetected $event): void
    {
        if ($event instanceof DeviceRegistered) {
            // The first device is the person signing up, so it is not news to them.
            if (Device::query()->where('user_id', $event->user->id)->count() > 1) {
                (new NewDeviceNotification($event->deviceLabel))->deliverTo($event->user);
            }

            return;
        }
        $message = $event->reasonCode === 'revoked_device'
            ? 'Your account was signed in to from a device you had removed.'
            : 'Several sign-in attempts with a wrong password were made on your account.';
        (new SecurityAlertNotification('Unusual sign-in activity on your SwasthoLink account', $message))->deliverTo($event->user);
    }
}
