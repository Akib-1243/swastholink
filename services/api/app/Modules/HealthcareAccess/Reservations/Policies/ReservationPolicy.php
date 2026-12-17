<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Reservations\Policies;

use App\Modules\HealthcareAccess\Reservations\Models\Reservation;
use App\Modules\HealthcareNetwork\Professionals\Services\ProviderAccess;
use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;

/**
 * Who may change a reservation.
 *
 * The patient who holds the place may release it, and the provider that offers
 * the slot may use it or release it, because a hold that has expired is the
 * provider's to reclaim.
 */
final class ReservationPolicy
{
    public function __construct(
        private CapabilityResolver $capabilities,
        private ProviderAccess $providers,
    ) {}

    /** The reservation is held by this account. */
    public function viewOwn(User $actor, Reservation $reservation): bool
    {
        return (int) $reservation->held_by === (int) $actor->id;
    }

    /** The actor may change the state of this reservation. */
    public function change(User $actor, Reservation $reservation): bool
    {
        return $this->viewOwn($actor, $reservation) || $this->serves($actor, $reservation);
    }

    /** Only the provider that offers the slot may use or release it. */
    public function serve(User $actor, Reservation $reservation): bool
    {
        return $this->serves($actor, $reservation);
    }

    private function serves(User $actor, Reservation $reservation): bool
    {
        $workspaceId = $reservation->availability?->serviceOffering?->workspace_id;

        if ($workspaceId === null) {
            return false;
        }

        if (in_array($workspaceId, $this->providers->workspaceIds($actor), true)) {
            return true;
        }

        return $this->capabilities->hasWorkspaceCapability($actor, $workspaceId, 'workspace.manage');
    }
}
