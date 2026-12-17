<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\OperatingRoomManagement\Policies;

use App\Modules\HealthcareOperations\OperatingRoomManagement\Models\OperatingRoom;
use App\Modules\HealthcareOperations\OperatingRoomManagement\Models\OperationBooking;
use App\Shared\Clinical\FacilityScope;
use App\Shared\Clinical\WorkspaceClinicalAccess;
use App\Modules\Platform\Identity\Models\User;

/**
 * Who may work in an operating room.
 *
 * A room belongs to a facility, and the facility to the organization that owns
 * the workspace. A booking belongs to the room it will happen in.
 */
final class OperatingRoomPolicy
{
    public function __construct(
        private WorkspaceClinicalAccess $access,
        private FacilityScope $facilities,
    ) {}

    /** The actor may read this room. */
    public function viewRoom(User $actor, OperatingRoom $room): bool
    {
        return $this->access->readsIn($actor, $this->facilities->workspaceIdOf($room->facility_id));
    }

    /** The actor may create or change this room. */
    public function writeRoom(User $actor, OperatingRoom $room): bool
    {
        return $this->access->actsIn($actor, $this->facilities->workspaceIdOf($room->facility_id));
    }

    /** The actor may read this booking. */
    public function viewBooking(User $actor, OperationBooking $booking): bool
    {
        return $this->access->readsIn($actor, $this->workspaceOfBooking($booking));
    }

    /** The actor may confirm, start, complete or cancel this booking. */
    public function workBooking(User $actor, OperationBooking $booking): bool
    {
        return $this->access->actsIn($actor, $this->workspaceOfBooking($booking));
    }

    /**
     * The facilities whose rooms the actor may read.
     *
     * @return list<string>
     */
    public function readableFacilityIds(User $actor): array
    {
        $facilityIds = [];
        foreach ($this->access->readableWorkspaceIds($actor) as $workspaceId) {
            foreach ($this->facilities->facilityIdsOf($workspaceId) as $facilityId) {
                $facilityIds[] = $facilityId;
            }
        }

        return array_values(array_unique($facilityIds));
    }

    private function workspaceOfBooking(OperationBooking $booking): ?string
    {
        $facilityId = OperationBooking::query()->whereKey($booking->getKey())
            ->join('operating_rooms', 'operating_rooms.id', '=', 'operation_bookings.room_id')
            ->value('operating_rooms.facility_id');

        return $facilityId === null ? null : $this->facilities->workspaceIdOf($facilityId);
    }
}
