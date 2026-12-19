<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Procurement\Policies;

use App\Modules\SupplyChain\Procurement\Models\ProcurementCase;
use App\Shared\Records\RecordPolicy;

/**
 * Who may read and change a procurement case.
 *
 * Managers of the workspace change these records; readers may read them.
 *
 * @extends RecordPolicy<ProcurementCase>
 */
final class ProcurementCasePolicy extends RecordPolicy
{

    /** References a form may only make to rows of the actor's own workspaces. */
    public const array REFERENCES = [];
}
