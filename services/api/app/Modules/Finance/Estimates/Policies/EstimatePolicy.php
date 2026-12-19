<?php

declare(strict_types=1);

namespace App\Modules\Finance\Estimates\Policies;

use App\Modules\Finance\Estimates\Models\Estimate;
use App\Shared\Records\RecordPolicy;

/**
 * Who may read and change a estimate.
 *
 * Managers of the workspace change these records; readers may read them.
 *
 * @extends RecordPolicy<Estimate>
 */
final class EstimatePolicy extends RecordPolicy
{

    /** References a form may only make to rows of the actor's own workspaces. */
    public const array REFERENCES = [];
}
