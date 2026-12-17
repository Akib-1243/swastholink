<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\DischargeManagement\Policies;

use App\Modules\HealthcareOperations\DischargeManagement\Models\DischargeSummary;
use App\Shared\Clinical\RecordScope;
use App\Shared\Clinical\WorkspaceClinicalAccess;
use App\Modules\Platform\Identity\Models\User;

/**
 * Who may change a discharge summary.
 *
 * A summary belongs to a patient record, and through it to the workspace where
 * the patient was treated.
 */
final class DischargeSummaryPolicy
{
    public function __construct(
        private WorkspaceClinicalAccess $access,
        private RecordScope $scope,
    ) {}

    /** The actor may read this summary. */
    public function view(User $actor, DischargeSummary $summary): bool
    {
        return $this->access->readsIn($actor, $this->scope->workspaceOfRecord($summary->record_id));
    }

    /** The actor may change or approve this summary. */
    public function write(User $actor, DischargeSummary $summary): bool
    {
        return $this->access->actsIn($actor, $this->scope->workspaceOfRecord($summary->record_id));
    }
}
