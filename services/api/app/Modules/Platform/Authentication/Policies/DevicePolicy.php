<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authentication\Policies;

use App\Modules\Platform\Authentication\Models\Device;
use App\Modules\Platform\Identity\Models\User;

final class DevicePolicy
{
    /** Devices are private: only their owner may see or remove them. */
    public function delete(User $actor, Device $device): bool
    {
        return $actor->id === $device->user_id;
    }
}
