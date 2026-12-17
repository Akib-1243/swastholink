<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\TransferManagement\Policies;

use App\Shared\Clinical\RecordScope;
use App\Shared\Clinical\WorkspaceClinicalAccess;
use App\Modules\HealthcareOperations\TransferManagement\Models\PatientTransfer;
use App\Modules\Platform\Identity\Models\User;

/**
 * Who may move a patient.
 *
 * A transfer belongs to the stay that is moving, and through it to the
 * workspace where the patient is.
 */
final class PatientTransferPolicy
{
    public function __construct(
        private WorkspaceClinicalAccess $access,
        private RecordScope $scope,
    ) {}

    /** The actor may read this transfer. */
    public function view(User $actor, PatientTransfer $transfer): bool
    {
        return $this->access->readsIn($actor, $this->scope->workspaceOfStay($transfer->stay_id));
    }

    /** The actor may accept, decline, complete or cancel this transfer. */
    public function work(User $actor, PatientTransfer $transfer): bool
    {
        return $this->access->actsIn($actor, $this->scope->workspaceOfStay($transfer->stay_id));
    }
}
