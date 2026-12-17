<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Reservations\Queries;

use App\Modules\HealthcareAccess\Availability\Models\OfferingAvailability;
use App\Modules\HealthcareAccess\Offerings\Models\ServiceOffering;
use App\Modules\HealthcareAccess\Reservations\Models\Reservation;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/**
 * The reservations the signed-in account may read.
 *
 * The holder sees the holds they took, and the provider sees the holds on the
 * slots it offers.
 */
final class ReservationQuery
{
    /**
     * @return LengthAwarePaginator<int, Reservation>
     */
    public function paginate(User $user, int $perPage, ?string $status = null, array $providerWorkspaceIds = []): LengthAwarePaginator
    {
        return Reservation::query()
            ->where(function (Builder $query) use ($user, $providerWorkspaceIds): void {
                $query->where('held_by', $user->id);

                if ($providerWorkspaceIds !== []) {
                    $query->orWhereIn('availability_id', $this->availabilityIdsIn($providerWorkspaceIds));
                }
            })
            ->when($status !== null && $status !== '', fn (Builder $query) => $query->where('status', $status))
            ->orderByDesc('created_at')->orderBy('id')
            ->paginate($perPage);
    }

    /** One reservation the account may read. */
    public function find(User $user, string $id, array $providerWorkspaceIds = []): Reservation
    {
        return Reservation::query()
            ->where(function (Builder $query) use ($user, $providerWorkspaceIds): void {
                $query->where('held_by', $user->id);

                if ($providerWorkspaceIds !== []) {
                    $query->orWhereIn('availability_id', $this->availabilityIdsIn($providerWorkspaceIds));
                }
            })
            ->findOrFail($id);
    }

    /**
     * The slots offered by the given workspaces.
     *
     * @param  list<string>  $workspaceIds
     * @return list<string>
     */
    private function availabilityIdsIn(array $workspaceIds): array
    {
        return OfferingAvailability::query()
            ->whereIn('service_offering_id', ServiceOffering::query()
                ->whereIn('workspace_id', $workspaceIds)
                ->select('id'))
            ->pluck('id')
            ->all();
    }
}
