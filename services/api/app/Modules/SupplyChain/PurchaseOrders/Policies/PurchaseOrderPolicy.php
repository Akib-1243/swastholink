<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\PurchaseOrders\Policies;

use App\Modules\SupplyChain\PurchaseOrders\Models\PurchaseOrder;
use App\Shared\Records\RecordPolicy;

/**
 * Who may read and change a purchase order.
 *
 * Managers of the workspace change these records; readers may read them.
 *
 * @extends RecordPolicy<PurchaseOrder>
 */
final class PurchaseOrderPolicy extends RecordPolicy
{

    /** References a form may only make to rows of the actor's own workspaces. */
    public const array REFERENCES = ['case_id' => 'procurement_cases', 'requisition_id' => 'requisitions', 'supplier_id' => 'suppliers'];

    /**
     * The design says the person who approved an order may not be the one who
     * raised it.
     */
    public function separatesDuties(PurchaseOrder $record, string $actorId): bool
    {
        return $record->ordered_by !== $actorId;
    }
}
