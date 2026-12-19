<?php

declare(strict_types=1);

namespace App\Modules\Finance\Coverage\Policies;

use App\Modules\Finance\Coverage\Models\InsuranceCoverage;
use App\Shared\Records\RecordPolicy;

/**
 * Who may read and change a insurance coverage.
 *
 * Platform staff with `catalog.manage` keep these records; they belong to no workspace.
 *
 * @extends RecordPolicy<InsuranceCoverage>
 */
final class InsuranceCoveragePolicy extends RecordPolicy
{
    protected const string ACCESS = 'platform';

    /** References a form may only make to rows of the actor's own workspaces. */
    public const array REFERENCES = [];
}
