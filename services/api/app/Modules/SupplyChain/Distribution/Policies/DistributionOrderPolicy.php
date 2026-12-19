<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Distribution\Policies;

use App\Modules\SupplyChain\Distribution\Models\DistributionOrder;
use App\Shared\Records\RecordPolicy;

/**
 * Who may read and change a distribution order.
 *
 * Managers of the workspace change these records; readers may read them. A row reaches its workspace through `warehouse_id warehouses`.
 *
 * @extends RecordPolicy<DistributionOrder>
 */
final class DistributionOrderPolicy extends RecordPolicy
{

    protected const array PATH = [['warehouse_id', 'warehouses']];

    /** References a form may only make to rows of the actor's own workspaces. */
    public const array REFERENCES = ['warehouse_id' => 'warehouses'];
}
