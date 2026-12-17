<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\CriticalCare\Policies;

use App\Modules\HealthcareOperations\CriticalCare\Models\CriticalCareStay;
use App\Shared\Clinical\RecordScope;
use App\Shared\Clinical\WorkspaceClinicalAccess;
use App\Modules\Platform\Identity\Models\User;

/**
 * Who may end a critical care stay.
 *
 * A stay belongs to the inpatient stay it belongs to, and through it to the
 * workspace where the patient is.
 */
final class CriticalCareStayPolicy
{
    public function __construct(
        private WorkspaceClinicalAccess $access,
        private RecordScope $scope,
    ) {}

    /** The actor may read this stay. */
    public function view(User $actor, CriticalCareStay $stay): bool
    {
        return $this->access->readsIn($actor, $this->scope->workspaceOfStay($stay->stay_id));
    }

    /** The actor may end this stay. */
    public function end(User $actor, CriticalCareStay $stay): bool
    {
        return $this->access->actsIn($actor, $this->scope->workspaceOfStay($stay->stay_id));
    }
}
