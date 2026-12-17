<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\OperatingRoomManagement\Queries;

use App\Modules\HealthcareOperations\OperatingRoomManagement\Models\OperatingRoom;
use App\Modules\HealthcareOperations\OperatingRoomManagement\Models\OperationBooking;
use App\Shared\Clinical\FacilityScope;
use App\Shared\Clinical\WorkspaceClinicalAccess;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/** The operating rooms and bookings the actor may read. */
final class OperatingRoomQuery
{
    public function __construct(
        private WorkspaceClinicalAccess $access,
        private FacilityScope $facilities,
    ) {}

    /**
     * @param  array<string, string|null>  $filters
     * @return LengthAwarePaginator<int, OperatingRoom>
     */
    public function paginate(User $user, array $filters, int $perPage): LengthAwarePaginator
    {
        return $this->visibleTo($user)
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->when($filters['facilityId'] ?? null, fn ($q, $id) => $q->where('facility_id', $id))
            ->orderBy('code')->orderBy('id')->paginate($perPage);
    }

    /**
     * @param  array<string, string|null>  $filters
     * @return LengthAwarePaginator<int, OperationBooking>
     */
    public function paginateBookings(User $user, array $filters, int $perPage): LengthAwarePaginator
    {
        return $this->visibleBookingsTo($user)
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->when($filters['roomId'] ?? null, fn ($q, $id) => $q->where('room_id', $id))
            ->orderByDesc('starts_at')->orderByDesc('id')->paginate($perPage);
    }

    /**
     * @return Builder<OperatingRoom>
     */
    public function visibleTo(User $user): Builder
    {
        return OperatingRoom::query()->whereIn('facility_id', $this->facilityIdsFor($user));
    }

    /**
     * @return Builder<OperationBooking>
     */
    public function visibleBookingsTo(User $user): Builder
    {
        return OperationBooking::query()->whereIn('room_id', function ($query) use ($user): void {
            $query->select('id')->from('operating_rooms')
                ->whereIn('facility_id', $this->facilityIdsFor($user));
        });
    }

    /**
     * @return list<string>
     */
    private function facilityIdsFor(User $user): array
    {
        $facilityIds = [];
        foreach ($this->access->readableWorkspaceIds($user) as $workspaceId) {
            foreach ($this->facilities->facilityIdsOf($workspaceId) as $facilityId) {
                $facilityIds[] = $facilityId;
            }
        }

        return array_values(array_unique($facilityIds));
    }
}
