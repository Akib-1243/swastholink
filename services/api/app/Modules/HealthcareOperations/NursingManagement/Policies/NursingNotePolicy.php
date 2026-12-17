<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\NursingManagement\Policies;

use App\Modules\HealthcareOperations\NursingManagement\Models\NursingNote;
use App\Shared\Clinical\RecordScope;
use App\Shared\Clinical\WorkspaceClinicalAccess;
use App\Modules\Platform\Identity\Models\User;

/**
 * Who may amend a nursing note.
 *
 * A note belongs to a patient record, and through it to the workspace where the
 * patient was treated.
 */
final class NursingNotePolicy
{
    public function __construct(
        private WorkspaceClinicalAccess $access,
        private RecordScope $scope,
    ) {}

    /** The actor may read this note. */
    public function view(User $actor, NursingNote $note): bool
    {
        return $this->access->readsIn($actor, $this->scope->workspaceOfRecord($note->record_id));
    }

    /** The actor may amend this note. */
    public function amend(User $actor, NursingNote $note): bool
    {
        return $this->access->actsIn($actor, $this->scope->workspaceOfRecord($note->record_id));
    }
}
