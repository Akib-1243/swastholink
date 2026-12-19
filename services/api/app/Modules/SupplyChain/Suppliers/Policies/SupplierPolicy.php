<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Suppliers\Policies;

use App\Modules\SupplyChain\Suppliers\Models\Supplier;
use App\Shared\Records\RecordPolicy;

/**
 * Who may read and change a supplier.
 *
 * Managers of the workspace change these records; readers may read them.
 *
 * @extends RecordPolicy<Supplier>
 */
final class SupplierPolicy extends RecordPolicy
{

    /** References a form may only make to rows of the actor's own workspaces. */
    public const array REFERENCES = [];
}
