<?php

declare(strict_types=1);

namespace App\Modules\Finance\Compensation\Policies;

use App\Modules\Finance\Compensation\Models\CompensationEntry;
use App\Shared\Records\RecordPolicy;

/**
 * Who may read and change a compensation entry.
 *
 * Managers of the workspace change these records; readers may read them. A row reaches its workspace through `membership_id memberships`.
 *
 * @extends RecordPolicy<CompensationEntry>
 */
final class CompensationEntryPolicy extends RecordPolicy
{

    protected const array PATH = [['membership_id', 'memberships']];

    /** References a form may only make to rows of the actor's own workspaces. */
    public const array REFERENCES = ['membership_id' => 'memberships'];
}
