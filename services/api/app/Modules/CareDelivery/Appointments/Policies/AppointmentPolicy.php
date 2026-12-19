<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Appointments\Policies;

use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;

/**
 * Who may look across every workspace's appointments and bookings.
 *
 * Providers and patients are scoped by ProviderCare, SlotBookingService and
 * BookingPolicy. This policy covers only platform staff, who read and never change
 * (owner decision, 19 December 2026).
 */
final class AppointmentPolicy
{
    public function __construct(private CapabilityResolver $capabilities) {}

    public function oversee(User $actor): bool
    {
        return $this->capabilities->hasPlatformCapability($actor, 'admin.enter')
            && $this->capabilities->hasPlatformCapability($actor, 'operations.read');
    }
}
