<?php

declare(strict_types=1);

namespace App\Modules\Finance\Settlements\Policies;

use App\Modules\Finance\Settlements\Models\Settlement;
use App\Shared\Records\RecordPolicy;

/**
 * Who may read and change a settlement.
 *
 * Managers of the workspace change these records; readers may read them.
 *
 * @extends RecordPolicy<Settlement>
 */
final class SettlementPolicy extends RecordPolicy
{

    /** References a form may only make to rows of the actor's own workspaces. */
    public const array REFERENCES = [];
}
