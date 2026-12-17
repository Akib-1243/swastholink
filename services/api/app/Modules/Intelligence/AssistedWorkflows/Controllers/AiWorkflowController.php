<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\AssistedWorkflows\Controllers;

use App\Modules\Intelligence\AssistedWorkflows\Enums\AiWorkflowStatus;
use App\Modules\Intelligence\AssistedWorkflows\Models\AiWorkflowDefinition;
use App\Modules\Intelligence\AssistedWorkflows\Policies\AiWorkflowPolicy;
use App\Modules\Intelligence\AssistedWorkflows\Queries\AiWorkflowQuery;
use App\Modules\Intelligence\AssistedWorkflows\Resources\AiWorkflowResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\ChangeStatusRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * The workflows the assistant may follow.
 *
 * Only the owner-approved state changes are served here (SL-API-1018 and
 * SL-API-1019). The list, read and create surfaces are still under contract
 * review, so they keep the routes they already have.
 */
final class AiWorkflowController
{
    public function __construct(
        private AiWorkflowQuery $workflows,
        private AiWorkflowPolicy $policy,
        private AuditService $audit,
    ) {}

    /** The workflow may now be used. */
    public function approve(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $workflow = $this->find($request, $id);
        abort_unless($this->policy->approve($this->user($request), $workflow), 403, 'You may not approve this workflow.');

        $workflow->step($request->integer('version'), AiWorkflowStatus::Approved, fn (): array => [
            'approved_by' => $this->user($request)->id,
        ]);
        $this->audit->record($request, 'ai.workflow.approve', 'ai_workflow_definition', $workflow->id, workspaceId: $workflow->workspace_id);

        return $this->respond($request, $workflow);
    }

    /** The workflow may no longer be used, but the record of it is kept. */
    public function retire(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $workflow = $this->find($request, $id);
        abort_unless($this->policy->retire($this->user($request), $workflow), 403, 'You may not retire this workflow.');

        $workflow->step($request->integer('version'), AiWorkflowStatus::Retired);
        $this->audit->record($request, 'ai.workflow.retire', 'ai_workflow_definition', $workflow->id, workspaceId: $workflow->workspace_id);

        return $this->respond($request, $workflow);
    }

    private function find(Request $request, string $id): AiWorkflowDefinition
    {
        return $this->workflows->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, AiWorkflowDefinition $workflow, int $status = 200): JsonResponse
    {
        return response()->json((new AiWorkflowResource($workflow))->resolve($request), $status);
    }
}
