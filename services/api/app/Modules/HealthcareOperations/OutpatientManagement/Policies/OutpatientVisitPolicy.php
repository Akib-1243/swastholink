<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\OutpatientManagement\Policies;

use App\Modules\HealthcareOperations\OutpatientManagement\Models\OutpatientVisit;
use App\Shared\Clinical\RecordScope;
use App\Shared\Clinical\WorkspaceClinicalAccess;
use App\Modules\Platform\Identity\Models\User;

/**
 * Who may change an outpatient visit.
 *
 * A visit belongs to an encounter, and through it to the workspace where the
 * patient was seen.
 */
final class OutpatientVisitPolicy
{
    public function __construct(
        private WorkspaceClinicalAccess $access,
        private RecordScope $scope,
    ) {}

    /** The actor may read this visit. */
    public function view(User $actor, OutpatientVisit $visit): bool
    {
        return $this->access->readsIn($actor, $this->scope->workspaceOfEncounter($visit->encounter_id));
    }

    /** The actor may start, complete or cancel this visit. */
    public function work(User $actor, OutpatientVisit $visit): bool
    {
        return $this->access->actsIn($actor, $this->scope->workspaceOfEncounter($visit->encounter_id));
    }
}
