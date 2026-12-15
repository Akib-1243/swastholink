<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authentication\Notifications;

use App\Modules\Platform\Identity\Notifications\SecurityAlertNotification;

final class NewDeviceNotification extends SecurityAlertNotification
{
    public function __construct(string $deviceLabel)
    {
        parent::__construct('New sign-in to your SwasthoLink account', "Your account was signed in to from a new device: {$deviceLabel}.");
    }
}
