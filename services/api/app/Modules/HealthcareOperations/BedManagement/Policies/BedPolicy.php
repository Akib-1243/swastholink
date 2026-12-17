<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\BedManagement\Policies;

use App\Modules\HealthcareOperations\BedManagement\Models\Bed;
use App\Shared\Clinical\FacilityScope;
use App\Shared\Clinical\WorkspaceClinicalAccess;
use App\Modules\Platform\Identity\Models\User;

/**
 * Who may change a bed.
 *
 * A bed belongs to a ward, and the ward to a facility, and the facility to
 * the organization that owns the workspace.
 */
final class BedPolicy
{
    public function __construct(
        private WorkspaceClinicalAccess $access,
        private FacilityScope $facilities,
    ) {}

    /** The actor may read this bed. */
    public function view(User $actor, Bed $bed): bool
    {
        return $this->access->readsIn($actor, $this->workspaceOfBed($bed));
    }

    /** The actor may change, assign or release this bed. */
    public function write(User $actor, Bed $bed): bool
    {
        return $this->access->actsIn($actor, $this->workspaceOfBed($bed));
    }

    /**
     * The facilities whose beds the actor may read.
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

    private function workspaceOfBed(Bed $bed): ?string
    {
        $facilityId = Bed::query()->whereKey($bed->getKey())
            ->join('wards', 'wards.id', '=', 'beds.ward_id')
            ->value('wards.facility_id');

        return $facilityId === null ? null : $this->facilities->workspaceIdOf($facilityId);
    }
}
