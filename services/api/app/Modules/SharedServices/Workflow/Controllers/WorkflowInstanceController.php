<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Workflow\Controllers;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\SharedServices\Workflow\Actions\CompleteWorkflowStep;
use App\Modules\SharedServices\Workflow\Actions\CreateWorkflowInstance;
use App\Modules\SharedServices\Workflow\Enums\WorkflowInstanceStatus;
use App\Modules\SharedServices\Workflow\Models\WorkflowInstance;
use App\Modules\SharedServices\Workflow\Policies\WorkflowInstancePolicy;
use App\Modules\SharedServices\Workflow\Queries\WorkflowInstanceQuery;
use App\Modules\SharedServices\Workflow\Requests\StoreWorkflowInstanceRequest;
use App\Modules\SharedServices\Workflow\Resources\WorkflowInstanceResource;
use App\Shared\Http\ChangeStatusRequest;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The workflow instance records of a workspace: list, read, create and their steps. */
final class WorkflowInstanceController
{
    public function __construct(
        private WorkflowInstanceQuery $records,
        private WorkflowInstancePolicy $policy,
        private CreateWorkflowInstance $create,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate($this->records->rules());
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));

        return Page::response($request, $page, WorkflowInstanceResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);

        return $this->respond($request, $record);
    }

    public function store(StoreWorkflowInstanceRequest $request): JsonResponse
    {
        $actor = $this->user($request);
        abort_unless($this->policy->mayCreate($actor), 403, 'You may not add workflow instance records.');
        $input = $request->validated();
        $this->policy->assertReferences($actor, $this->create->columns($input), WorkflowInstancePolicy::REFERENCES);
        $record = $this->create->handle($input, $actor);
        // Checked after the insert, inside the transaction, so a record placed outside the actor's workspaces is rolled back.
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not add records there.');
        $this->audit->record($request, 'workflow_instance.create', 'workflow_instance', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record->refresh(), 201);
    }

    /** Cancel: workflow. */
    public function cancel(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), WorkflowInstanceStatus::Cancelled);
        $this->audit->record($request, 'workflow_instance.cancel', 'workflow_instance', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record->refresh());
    }

    /** Finishes the open step; the next one opens, or the workflow completes. */
    public function completeStep(ChangeStatusRequest $request, CompleteWorkflowStep $complete, string $id, string $stepId): JsonResponse
    {
        $actor = $this->user($request);
        $record = WorkflowInstance::query()->whereKey($this->find($request, $id)->id)->lockForUpdate()->firstOrFail();
        $step = $complete->handle($actor, $record, $stepId, $request->integer('version'), $this->policy->mayManage($actor, $record));
        $this->audit->record($request, 'workflow_instance.complete_step', 'workflow_instance', $record->id, workspaceId: $record->workspace_id);

        return response()->json([
            'id' => $step->id,
            'instanceId' => $step->instance_id,
            'stepKey' => $step->step_key,
            'position' => $step->position,
            'status' => $step->status,
            'completedAt' => $step->completed_at?->toIso8601ZuluString(),
            'version' => $step->version,
            'workflowStatus' => $record->refresh()->status->value,
        ]);
    }

    private function find(Request $request, string $id): WorkflowInstance
    {
        return $this->records->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, WorkflowInstance $record, int $status = 200): JsonResponse
    {
        return response()->json((new WorkflowInstanceResource($record))->resolve($request), $status);
    }
}
