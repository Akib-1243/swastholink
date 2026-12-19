<?php

declare(strict_types=1);

namespace App\Modules\Finance\Insurance\Policies;

use App\Modules\Finance\Insurance\Models\Insurer;
use App\Shared\Records\RecordPolicy;

/**
 * Who may read and change a insurer.
 *
 * Platform staff with `catalog.manage` keep these records; they belong to no workspace.
 *
 * @extends RecordPolicy<Insurer>
 */
final class InsurerPolicy extends RecordPolicy
{
    protected const string ACCESS = 'platform';

    /** References a form may only make to rows of the actor's own workspaces. */
    public const array REFERENCES = [];
}
