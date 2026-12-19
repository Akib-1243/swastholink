<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Requisitions\Policies;

use App\Modules\SupplyChain\Requisitions\Models\Requisition;
use App\Shared\Records\RecordPolicy;

/**
 * Who may read and change a requisition.
 *
 * Managers of the workspace change these records; readers may read them.
 *
 * @extends RecordPolicy<Requisition>
 */
final class RequisitionPolicy extends RecordPolicy
{

    /** References a form may only make to rows of the actor's own workspaces. */
    public const array REFERENCES = ['case_id' => 'procurement_cases', 'warehouse_id' => 'warehouses'];

    /**
     * The design says the person who approved a requisition may not be the one
     * who asked for it.
     */
    public function separatesDuties(Requisition $record, string $actorId): bool
    {
        return $record->requested_by !== $actorId;
    }
}
