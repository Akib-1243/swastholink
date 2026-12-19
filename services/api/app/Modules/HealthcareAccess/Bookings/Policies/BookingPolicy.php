<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Bookings\Policies;

use App\Modules\HealthcareAccess\Bookings\Models\Booking;
use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\HealthcareNetwork\Professionals\Services\ProviderAccess;
use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;

/**
 * Who may change a booking.
 *
 * A booking is made by a patient for a provider. Two different jobs therefore
 * act on it:
 *
 *  - the patient may cancel their own booking, and may do so at any time
 *    before the visit happens;
 *  - the provider that the booking names confirms it, completes it, and marks
 *    it as a no-show, because only they know whether the patient came.
 */
final class BookingPolicy
{
    public function __construct(
        private CapabilityResolver $capabilities,
        private ProviderAccess $providers,
    ) {}

    /** The booking belongs to this patient's profile. */
    public function viewOwn(User $actor, Booking $booking): bool
    {
        return $booking->patient_id === $this->ownPatientId($actor);
    }

    /**
     * The actor may change the state of this booking.
     *
     * The provider answers for the workspace that serves the booking, and the
     * patient answers for their own booking.
     */
    public function change(User $actor, Booking $booking): bool
    {
        return $this->serves($actor, $booking) || $this->viewOwn($actor, $booking);
    }

    /** Only the provider that serves the booking may confirm, complete or record a no-show. */
    public function serve(User $actor, Booking $booking): bool
    {
        return $this->serves($actor, $booking);
    }

    /** Only the patient who made the booking may cancel it. */
    public function cancel(User $actor, Booking $booking): bool
    {
        return $this->viewOwn($actor, $booking);
    }

    /**
     * The actor works in the workspace that serves this booking.
     */
    private function serves(User $actor, Booking $booking): bool
    {
        return $this->servesWorkspace($actor, $booking->workspace_id);
    }

    /** The actor works in this workspace, so may list and read the bookings it serves. */
    public function servesWorkspace(User $actor, string $workspaceId): bool
    {
        if (in_array($workspaceId, $this->providers->workspaceIds($actor), true)) {
            return true;
        }

        return $this->capabilities->hasWorkspaceCapability($actor, $workspaceId, 'workspace.manage');
    }

    /** The signed-in patient's own profile, if they have one. */
    private function ownPatientId(User $actor): ?string
    {
        return Patient::query()->where('user_id', $actor->id)->where('status', 'active')->value('id');
    }
}
