<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\WardManagement\Policies;

use App\Shared\Clinical\FacilityScope;
use App\Shared\Clinical\WorkspaceClinicalAccess;
use App\Modules\HealthcareOperations\WardManagement\Models\Ward;
use App\Modules\Platform\Identity\Models\User;

/**
 * Who may change a ward.
 *
 * A ward belongs to a facility, and the facility belongs to the organization
 * that owns the workspace, so the ward is reachable from that workspace.
 */
final class WardPolicy
{
    public function __construct(
        private WorkspaceClinicalAccess $access,
        private FacilityScope $facilities,
    ) {}

    /** The actor may read this ward. */
    public function view(User $actor, Ward $ward): bool
    {
        return $this->access->readsIn($actor, $this->facilities->workspaceIdOf($ward->facility_id));
    }

    /** The actor may change this ward. */
    public function write(User $actor, Ward $ward): bool
    {
        return $this->access->actsIn($actor, $this->facilities->workspaceIdOf($ward->facility_id));
    }

    /**
     * The facilities whose wards the actor may read.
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
}
