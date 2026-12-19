<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Workflow\Queries;

use App\Modules\SharedServices\Workflow\Models\WorkflowInstance;
use App\Modules\SharedServices\Workflow\Policies\WorkflowInstancePolicy;
use App\Shared\Records\RecordQuery;

/**
 * The workflow instance records a user may see.
 *
 * @extends RecordQuery<WorkflowInstance>
 */
final class WorkflowInstanceQuery extends RecordQuery
{
    protected const array FILTERS = [
        'workspaceId' => 'workspace_id',
    ];

    protected const ?string SEARCH = null;

    public function __construct(WorkflowInstancePolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return WorkflowInstance::class;
    }
}
