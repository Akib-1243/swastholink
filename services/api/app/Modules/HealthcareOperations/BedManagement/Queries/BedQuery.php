<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\BedManagement\Queries;

use App\Modules\HealthcareOperations\BedManagement\Models\Bed;
use App\Shared\Clinical\FacilityScope;
use App\Shared\Clinical\WorkspaceClinicalAccess;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/** The beds the actor may read. */
final class BedQuery
{
    public function __construct(
        private WorkspaceClinicalAccess $access,
        private FacilityScope $facilities,
    ) {}

    /**
     * @param  array<string, string|null>  $filters
     * @return LengthAwarePaginator<int, Bed>
     */
    public function paginate(User $user, array $filters, int $perPage): LengthAwarePaginator
    {
        return $this->visibleTo($user)
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->when($filters['wardId'] ?? null, fn ($q, $id) => $q->where('ward_id', $id))
            ->orderBy('code')->orderBy('id')->paginate($perPage);
    }

    /**
     * @return Builder<Bed>
     */
    public function visibleTo(User $user): Builder
    {
        return Bed::query()->whereIn('ward_id', function ($query) use ($user): void {
            $query->select('id')->from('wards')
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
