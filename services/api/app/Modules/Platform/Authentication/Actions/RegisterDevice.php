<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authentication\Actions;

use App\Modules\Platform\Authentication\Events\DeviceRegistered;
use App\Modules\Platform\Authentication\Services\DeviceService;
use App\Modules\Platform\Identity\Models\User;

/**
 * Record a newly signed-in device for an account.
 */
final class RegisterDevice
{
    public function __construct(
        private readonly DeviceService $devices,
    ) {}

    public function handle(User $user, string $userAgent): string
    {
        $label = $this->devices->deviceLabel($userAgent);

        DeviceRegistered::dispatch($user, $label);

        return $label;
    }
}
