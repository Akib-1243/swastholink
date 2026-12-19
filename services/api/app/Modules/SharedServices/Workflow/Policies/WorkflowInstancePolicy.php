<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Workflow\Policies;

use App\Modules\SharedServices\Workflow\Models\WorkflowInstance;
use App\Shared\Records\RecordPolicy;

/**
 * Who may read and change a workflow instance.
 *
 * Managers of the workspace change these records; readers may read them.
 *
 * @extends RecordPolicy<WorkflowInstance>
 */
final class WorkflowInstancePolicy extends RecordPolicy
{

    /** References a form may only make to rows of the actor's own workspaces. */
    public const array REFERENCES = [];
}
